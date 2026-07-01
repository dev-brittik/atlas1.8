<?php

namespace App\Services\Gateways;

use App\Models\PaymentGateway;
use Stripe\StripeClient;

class Stripe
{
    public static function get_keys()
    {
        $stripe = PaymentGateway::where('identifier', 'stripe')->first();

        $keys = json_decode($stripe->api_keys, true);

        if (! $stripe || ! is_array($keys)) {
            return false;
        }

        $key_type = $stripe->test_mode ? 'secret_key' : 'secret_live_key';

        if (! isset($keys[$key_type])) {
            return false;
        }

        return $keys[$key_type];
    }

    public static function checkout()
    {
        $payment_details = session('payment_details');

        $stripe_key = self::get_keys();
        if (! $stripe_key) {
            return false;
        }

        $stripe = new StripeClient($stripe_key);

        $response = $stripe->checkout->sessions->create([
            'line_items'  => [
                [
                    'price_data' => [
                        'product_data' => [
                            'name' => $payment_details['purchase_title'],
                        ],
                        'unit_amount'  => $payment_details['payable_amount'] * 100,
                        'currency'     => 'USD',
                    ],
                    'quantity'   => 1,
                ],
            ],
            'mode'        => 'payment',
            'success_url' => route('checkout.complete', 'stripe') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => $payment_details['cancel_url'],
        ]);

        return redirect($response['url']);
    }

    public static function payment_status($request)
    {
        $payment_details = session('payment_details');

        $stripe_key = self::get_keys();
        if (empty($request['session_id']) || ! $stripe_key) {
            return false;
        }

        $stripe = new StripeClient($stripe_key);

        $session = $stripe->checkout->sessions->retrieve($request['session_id']);
        return $session->payment_status === 'paid' ? true : false;
    }
}
