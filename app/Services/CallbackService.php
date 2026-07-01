<?php

namespace App\Services;

use App\Models\Milestone;
use App\Models\Package;
use App\Models\Project;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CallbackService
{
    public function __construct(private $session, private $payment)
    {
    }

    public function create_package_project(): void
    {
        $package = Package::with('services')->whereIn('id', $this->payment->reference_ids())->first();

        $service_titles = $package->services->pluck('title')->implode(', ');
        $description    = $package->title . ($service_titles ? " ({$service_titles})" : '');

        self::create_new_project($description);
    }

    public function create_service_project(): void
    {
        $description = 'Service : ' . $this->payment->reference_items(true);
        self::create_new_project($description);
    }

    public function confirm_milestone_payment(): void
    {
        Milestone::whereIn('id', $this->payment->reference_ids())->update([
            'payment_id' => $this->payment->id,
            'status'     => 1,
        ]);
    }

    private function create_new_project($description)
    {
        $data['title']       = "Custom project by {$this->payment->reference()}";
        $data['slug']        = slugify($data['title']);
        $data['code']        = Str::random(10);
        $data['product_id']  = $this->session['custom_fields']['product_id'];
        $data['customer_id'] = $this->payment->user_id;
        $data['description'] = "{$this->payment->reference()} : " . $description;
        $data['message']     = $this->session['custom_fields']['message'];
        $data['budget']      = $this->payment->payable_amount;

        $project = Project::create($data);

        $this->session['success_url'] = route('projects.show', [$project->slug, $project->code]);
        Session::put('payment_details', $this->session);

        self::create_new_milestone($project);
    }

    private function create_new_milestone($project): void
    {
        $data['title']      = "Paid by {$this->payment->reference()}";
        $data['amount']     = $this->payment->payable_amount;
        $data['project_id'] = $project->id;
        $data['payment_id'] = $this->payment->id;
        $data['status']     = true;

        Milestone::create($data);
    }
}