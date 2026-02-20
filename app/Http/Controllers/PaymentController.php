<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function createIntent(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $order = Order::findOrFail($request->order_id);

        $intent = PaymentIntent::create([
            'amount'   => (int)($order->total * 100), // cents
            'currency' => 'usd',
            'metadata' => ['order_number' => $order->order_number],
        ]);

        return response()->json(['client_secret' => $intent->client_secret]);
    }

    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            return response('Webhook error', 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;
            $orderNumber   = $paymentIntent->metadata->order_number;

            Order::where('order_number', $orderNumber)->update([
                'payment_status' => 'paid',
                'payment_id'     => $paymentIntent->id,
                'status'         => 'processing',
            ]);
        }

        return response('OK', 200);
    }
}
