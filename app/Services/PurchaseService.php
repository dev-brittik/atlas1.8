<?php

namespace App\Services;

use App\Models\PaymentGateway;
use App\Models\PurchaseHistory;
use App\Services\CallbackService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PurchaseService
{
    // this method is used to prepare data for payment by globally
    public static function preparePaymentData($prepared_data)
    {
        if (! isset($prepared_data['reference_type']) || ! isset($prepared_data['reference_ids'])) {
            return false;
        }

        $model = "App\\Models\\" . Str::studly($prepared_data['reference_type']);
        if (! class_exists($model)) {
            return false;
        }

        $items_collection = $model::whereIn('id', $prepared_data['reference_ids'])->get();
        if ($items_collection->isEmpty()) {
            return false;
        }

        $items = $items_collection->map(
            function ($item) {
                return [
                    'id'        => $item->id,
                    'title'     => $item->title,
                    'sub_title' => '',
                    'discount'  => isset($item->discount) ? $item->discount : 0,
                    'price'     => isset($item->price) ? $item->price : (isset($item->amount) ? $item->amount : 0),
                ];
            })?->toArray() ?? [];

        $payment_details = [
            'items'          => $items,
            'purchase_title' => "Payment for {$prepared_data['reference_type']} - " . implode(', ', array_column($items, 'title')),
            'reference_type' => $prepared_data['reference_type'],
            'callback'       => Arr::get($prepared_data, 'callback', []),
            'coupon'         => Arr::get($prepared_data, 'coupon'),
            'custom_fields'  => Arr::get($prepared_data, 'custom_fields', []),
            'success_url'    => Arr::get($prepared_data, 'success_url', route('home')),
            'cancel_url'     => Arr::get($prepared_data, 'cancel_url', route('home')),
        ];

        $amount          = get_calculated_price($items, $payment_details['coupon']);
        $payment_details = array_merge($payment_details, $amount);

        Session::put('payment_details', $payment_details);
        return true;
    }

    // this method is used to store all type of purchases (service, package, ebook, product etc.) in the database
    public static function storePurchaseData($payment_details, $identifier, $transaction_details)
    {

        try {
            DB::transaction(function () use ($payment_details, $identifier, $transaction_details) {
                $data['invoice']             = Str::random(15);
                $data['user_id']             = auth()->user()->id;
                $data['reference_type']      = "App\\Models\\" . Str::studly($payment_details['reference_type']);
                $data['reference_items']     = $payment_details['items'];
                $data['currency_id']         = get_settings('currency');
                $data['gateway_id']          = PaymentGateway::where('identifier', $identifier)->value('id');
                $data['coupon_id']           = $payment_details['coupon'];
                $data['discount']            = $payment_details['discount'];
                $data['tax']                 = $payment_details['tax'];
                $data['payable_amount']      = $payment_details['payable_amount'];
                $data['commission']          = get_commission($payment_details['payable_amount']);
                $data['transaction_details'] = $transaction_details;
                $data['status']              = true;

                $purchased_data = PurchaseHistory::create($data);

                // run callback functions
                $callback = new CallbackService(session('payment_details'), $purchased_data);
                foreach ($payment_details['callback'] as $function) {
                    $callback->{$function}();
                }
            });

            return true;
        } catch (\Exception $e) {
            dd($e->getMessage());
            return false;
        }
    }
}
