<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function purchase_package(Request $request)
    {
        return $this->handlePurchase($request, [
            'reference_type' => 'package',
            'callback'       => ['create_package_project'],
        ]);
    }

    public function purchase_service(Request $request)
    {
        return $this->handlePurchase($request, [
            'reference_type' => 'service',
            'callback'       => ['create_service_project'],
        ]);
    }

    public function milestone_payment(Request $request)
    {
        $unpaid_milestones = Milestone::whereIn('id', $request->id)->get();

        $ids = [];
        foreach ($unpaid_milestones as $milestone) {
            if (! $milestone->isPaid()) {
                $ids[] = $milestone->id;
            }
        }

        $request->merge(['id' => $ids]);

        return $this->handlePurchase($request, [
            'reference_type' => 'milestone',
            'callback'       => ['confirm_milestone_payment'],
            'custom_fields'  => ['customer_requirement' => false],
            'success_url'    => url()->previous(),
            'cancel_url'     => url()->previous(),
        ]);
    }

    private function handlePurchase($request, $config)
    {
        $reference = Str::plural($config['reference_type'] ?? '');

        $base_rules       = $this->getRules($reference);
        $additional_rules = isset($config['additional_rules']) ? $config['additional_rules'] : [];

        $base_messages       = $this->getCustomValidationMessages();
        $additional_messages = isset($config['additional_rules']) ? $config['additional_rules'] : [];

        $rules    = array_merge($base_rules, $additional_rules);
        $messages = array_merge($base_messages, $additional_messages);

        $validated = $request->validate($rules, $messages);

        $prepared_data['reference_ids'] = $validated['id'];
        foreach ($config as $key => $value) {
            $prepared_data[$key] = $value;
        }

        $get_payment_data = PurchaseService::preparePaymentData($prepared_data);

        if ($get_payment_data === false) {
            return redirect()->back()->with('error', get_phrase('Something went wrong. Contact admin.'));
        }

        return to_route('checkout');
    }

    private function getRules($reference)
    {
        return [
            'id'   => 'required|array',
            'id.*' => "required|exists:{$reference},id",
        ];
    }

    private function getCustomValidationMessages()
    {
        return [
            'id.required'   => get_phrase('Please select at least one item.'),
            'id.*.required' => get_phrase('Each selected item must be valid.'),
            'id.*.exists'   => get_phrase('One or more selected item do not exist.'),
        ];
    }
}