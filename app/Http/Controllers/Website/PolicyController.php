<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;

class PolicyController extends Controller
{
    public function privacy_policy()
    {
        $page_data['policy'] = 'privacy policy';
        $page_data['content'] = get_settings('privacy_policy');
        
        return view('website::policy.index', $page_data);
    }

    public function refund_policy()
    {
        $page_data['policy'] = 'refund policy';
        $page_data['content'] = get_settings('refund_policy');
        
        return view('website::policy.index', $page_data);
    }

    public function support_policy()
    {
        $page_data['policy'] = 'support policy';
        $page_data['content'] = get_settings('support_policy');
        
        return view('website::policy.index', $page_data);
    }

    public function terms_of_use()
    {
        $page_data['policy'] = 'terms of use';
        $page_data['content'] = get_settings('terms_of_use');
        
        return view('website::policy.index', $page_data);
    }
}
