<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PurchaseHistory;
use Illuminate\Http\Request;

class PurchaseHistoryController extends Controller
{
    public function index()
    {
        $query = PurchaseHistory::query()->with(['user', 'gateway']);

        if (is_customer()) {
            $query->where('user_id', auth()->user()->id);
        }

        $page_data['purchase_history'] = $query->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::purchase_history.index', $page_data);
    }

    public function invoice($invoice)
    {
        $page_data['invoice'] = PurchaseHistory::with(['user', 'gateway'])->where('invoice', $invoice)->firstOrFail();
        return view('backend::purchase_history.invoice', $page_data);
    }
}
