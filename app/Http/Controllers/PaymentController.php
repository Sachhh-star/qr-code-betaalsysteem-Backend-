<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class PaymentController extends Controller
{
    public function checkout(Request $request, Order $order)
    {
        $request->validate([
            'qr_token' => ['required', 'string'],
        ]);

        $order->load(['restaurantTable', 'orderItems.dish', 'payments']);

        if ($request->input('qr_token') !== $order->restaurantTable->qr_token) {
            abort(403, 'Deze bestelling hoort niet bij jouw tafel.');
        }

        // check if it not double pay or charged
        if ($order->payments->contains('status', 'betaald')) {
            abort(422, 'Deze bestelling is al betaald.');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'line_items' => $order->orderItems->map(fn ($item) => [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => ['name' => $item->dish->name],
                    'unit_amount' => (int) round($item->unit_price * 100),
                ],
                'quantity' => $item->quantity,
            ])->all(),
            'success_url' => config('app.frontend_url').'/betaald?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => config('app.frontend_url').'/tafel/'.$order->restaurantTable->qr_token,
            'metadata' => ['order_id' => $order->id],
        ]);

        Payment::create([
            'order_id' => $order->id,
            'provider' => 'stripe',
            'provider_payment_id' => $session->id,
            'amount' => $order->total_price,
            'status' => 'open',
        ]);

        return response()->json([
            'data' => ['checkout_url' => $session->url],
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'session_id' => ['required', 'string'],
        ]);

        $payment = Payment::where('provider', 'stripe')
            ->where('provider_payment_id', $request->input('session_id'))
            ->firstOrFail();

        if ($payment->status !== 'betaald') {
            $stripe = new StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($payment->provider_payment_id);

            if ($session->payment_status === 'paid') {
                $payment->update(['status' => 'betaald']);
            }
        }

        return response()->json([
            'data' => [
                'order_id' => $payment->order_id,
                'status' => $payment->status,
                'amount' => $payment->amount,
            ],
        ]);
    }
}
