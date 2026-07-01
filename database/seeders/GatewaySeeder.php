<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use App\Models\PaymentGatewayKey;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gateways = ['paypal', 'stripe', 'razorpay', 'flutterwave', 'paytm', 'offline'];
        foreach ($gateways as $gateway) {
            PaymentGateway::create([
                'title'       => ucfirst($gateway),
                'identifier'  => $gateway,
                'api_key'     => ['hello' => 1],
                'currency_id' => 1,
                'description' => '',
                'test_mode'   => 1,
                'status'      => 1,
            ]);
        }
    }
}