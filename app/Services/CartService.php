<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'restaurant_cart';

    public function getCart(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function addItem(int $menuItemId, int $quantity = 1, ?int $variantId = null, array $addons = [], string $notes = ''): array
    {
        $menuItem = MenuItem::with(['variants', 'addons'])->findOrFail($menuItemId);
        $cart     = $this->getCart();
        $cartKey  = $menuItemId . '_' . ($variantId ?? '0');

        $variant = $variantId ? $menuItem->variants->find($variantId) : null;
        $price   = $variant ? $variant->price : $menuItem->effective_price;

        // Calculate addon total
        $addonTotal = 0;
        $selectedAddons = [];
        if (!empty($addons)) {
            foreach ($menuItem->addons as $addon) {
                if (in_array($addon->id, $addons)) {
                    $addonTotal += $addon->price;
                    $selectedAddons[] = ['id' => $addon->id, 'name' => $addon->name, 'price' => $addon->price];
                }
            }
        }

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id'           => $menuItem->id,
                'cart_key'     => $cartKey,
                'name'         => $menuItem->name,
                'image'        => $menuItem->image_url,
                'price'        => $price + $addonTotal,
                'base_price'   => $price,
                'variant_id'   => $variantId,
                'variant_name' => $variant?->name,
                'addons'       => $selectedAddons,
                'addon_total'  => $addonTotal,
                'quantity'     => $quantity,
                'notes'        => $notes,
                'slug'         => $menuItem->slug,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);

        return $cart;
    }

    public function updateQuantity(string $cartKey, int $quantity): array
    {
        $cart = $this->getCart();

        if ($quantity <= 0) {
            unset($cart[$cartKey]);
        } elseif (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
        }

        Session::put(self::SESSION_KEY, $cart);

        return $cart;
    }

    public function removeItem(string $cartKey): array
    {
        $cart = $this->getCart();
        unset($cart[$cartKey]);
        Session::put(self::SESSION_KEY, $cart);

        return $cart;
    }

    public function clearCart(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function getItemCount(): int
    {
        return array_sum(array_column($this->getCart(), 'quantity'));
    }

    public function calculateTotals(?string $couponCode = null): array
    {
        $cart     = $this->getCart();
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Tax
        $taxRate = (float) Setting::get('tax_rate', 8.5) / 100;
        $tax     = round($subtotal * $taxRate, 2);

        // Delivery fee
        $deliveryFee = (float) Setting::get('delivery_fee', 4.99);
        $freeDeliveryMin = (float) Setting::get('free_delivery_minimum', 50);
        if ($subtotal >= $freeDeliveryMin) $deliveryFee = 0;

        // Coupon
        $discount = 0;
        $coupon   = null;
        if ($couponCode) {
            $coupon = Coupon::where('code', strtoupper($couponCode))->first();
            if ($coupon && $coupon->is_valid) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $total = max(0, $subtotal + $tax + $deliveryFee - $discount);

        return [
            'cart'         => $cart,
            'subtotal'     => round($subtotal, 2),
            'tax'          => $tax,
            'delivery_fee' => $deliveryFee,
            'discount'     => $discount,
            'coupon'       => $coupon,
            'total'        => round($total, 2),
            'item_count'   => array_sum(array_column($cart, 'quantity')),
        ];
    }

    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }
}
