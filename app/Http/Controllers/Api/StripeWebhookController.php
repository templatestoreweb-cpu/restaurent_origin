<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly StripeClient $stripe
    ) {}

    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        match ($event->type) {
            'payment_intent.succeeded' => $this->handlePaymentSuccess($event->data->object),
            'payment_intent.payment_failed' => $this->handlePaymentFailed($event->data->object),
            default => null,
        };

        return response()->json(['status' => 'ok']);
    }

    private function handlePaymentSuccess(object $paymentIntent): void
    {
        $order = $this->orderService->handlePaymentSuccess($paymentIntent->id);
        if ($order) {
            // Dispatch order confirmed notification
            try {
                $order->user?->notify(new \App\Notifications\OrderConfirmed($order));
            } catch (\Exception) {}
        }
    }

    private function handlePaymentFailed(object $paymentIntent): void
    {
        $order = \App\Models\Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        $order?->update(['payment_status' => 'failed']);
    }
}
