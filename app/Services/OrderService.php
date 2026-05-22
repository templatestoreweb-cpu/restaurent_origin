<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Stripe\StripeClient;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly ?StripeClient $stripe = null,
    ) {}

    /**
     * Create order from cart data.
     */
    public function createFromCart(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $cart     = $this->cartService->getCart();
            $pricing  = $this->cartService->calculateTotals($data['coupon_code'] ?? null);

            $order = Order::create([
                'user_id'              => Auth::id(),
                'branch_id'            => $data['branch_id'] ?? null,
                'coupon_id'            => $pricing['coupon']?->id,
                'customer_name'        => $data['name'],
                'customer_email'       => $data['email'],
                'customer_phone'       => $data['phone'] ?? null,
                'type'                 => $data['type'] ?? 'delivery',
                'delivery_address'     => $data['address'] ?? null,
                'delivery_city'        => $data['city'] ?? null,
                'delivery_state'       => $data['state'] ?? null,
                'delivery_zip'         => $data['zip'] ?? null,
                'delivery_instructions'=> $data['instructions'] ?? null,
                'scheduled_for'        => $data['scheduled_for'] ?? null,
                'subtotal'             => $pricing['subtotal'],
                'tax_amount'           => $pricing['tax'],
                'delivery_fee'         => $pricing['delivery_fee'],
                'discount_amount'      => $pricing['discount'],
                'tip_amount'           => $data['tip'] ?? 0,
                'total'                => $pricing['total'],
                'payment_method'       => $data['payment_method'] ?? 'stripe',
                'special_instructions' => $data['special_instructions'] ?? null,
            ]);

            // Create order items
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'            => $order->id,
                    'menu_item_id'        => $item['id'],
                    'variant_id'          => $item['variant_id'] ?? null,
                    'name'                => $item['name'],
                    'variant_name'        => $item['variant_name'] ?? null,
                    'quantity'            => $item['quantity'],
                    'unit_price'          => $item['price'],
                    'total_price'         => $item['price'] * $item['quantity'],
                    'selected_addons'     => $item['addons'] ?? [],
                    'special_instructions'=> $item['notes'] ?? null,
                ]);

                // Increment order count on menu item
                MenuItem::find($item['id'])?->incrementOrders();
            }

            // Increment coupon usage
            if ($pricing['coupon']) {
                $pricing['coupon']->increment('usage_count');
            }

            // Clear cart
            $this->cartService->clearCart();

            return $order;
        });
    }

    /**
     * Create Stripe PaymentIntent for an order.
     */
    public function createPaymentIntent(Order $order): \Stripe\PaymentIntent
    {
        if (! $this->stripe) {
            throw new \RuntimeException('Stripe is not configured. Add STRIPE_KEY and STRIPE_SECRET to your .env file.');
        }

        $intent = $this->stripe->paymentIntents->create([
            'amount'               => (int) ($order->total * 100), // cents
            'currency'             => strtolower($order->currency),
            'automatic_payment_methods' => ['enabled' => true],
            'metadata'             => [
                'order_id'     => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        $order->update(['stripe_payment_intent_id' => $intent->id]);

        return $intent;
    }

    /**
     * Handle Stripe webhook for payment confirmation.
     */
    public function handlePaymentSuccess(string $paymentIntentId): ?Order
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();
        if (! $order) return null;

        $order->update([
            'payment_status' => 'paid',
            'status'         => 'confirmed',
        ]);

        return $order;
    }

    /**
     * Cancel an order (with optional reason).
     */
    public function cancelOrder(Order $order, string $reason = ''): bool
    {
        if (in_array($order->status, ['delivered', 'cancelled'])) {
            return false;
        }

        $order->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at'        => now(),
        ]);

        return true;
    }

    /**
     * Update order status.
     */
    public function updateStatus(Order $order, string $status): Order
    {
        $updates = ['status' => $status];

        if ($status === 'delivered') {
            $updates['delivered_at'] = now();
        }

        $order->update($updates);

        return $order->fresh();
    }

    /**
     * Get order statistics for dashboard.
     */
    public function getStats(string $period = 'today'): array
    {
        $query = Order::query()->where('payment_status', 'paid');

        $query = match($period) {
            'today'  => $query->whereDate('created_at', today()),
            'week'   => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month'  => $query->whereMonth('created_at', now()->month),
            'year'   => $query->whereYear('created_at', now()->year),
            default  => $query,
        };

        return [
            'total_orders'   => (clone $query)->count(),
            'total_revenue'  => (clone $query)->sum('total'),
            'avg_order_value'=> (clone $query)->avg('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];
    }

    /**
     * Get revenue chart data (last 30 days).
     */
    public function getRevenueChart(): array
    {
        return Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(29))
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }
}
