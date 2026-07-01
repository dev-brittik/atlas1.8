<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function create()
    {
        return view('backend::milestones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string',
            'amount'     => 'required|numeric',
            'project_id' => 'required|exists:projects,id',
        ]);

        Milestone::create($validated);
        return redirect()->back()->with('success', get_phrase('Milestone has been added.'));
    }

    public function edit($id)
    {
        $page_data['milestone'] = Milestone::findOrFail($id);
        return view('backend::milestones.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $milestone = Milestone::findOrFail($id);

        $validated = $request->validate([
            'title'  => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $milestone->update($validated);
        return redirect()->back()->with('success', get_phrase('Milestone has been updated.'));
    }

    public function delete($id)
    {
        $milestone = Milestone::findOrFail($id);
        $milestone->delete();
        return redirect()->back()->with('success', get_phrase('Milestone has been deleted.'));
    }

    public function invoice($id)
    {
        $milestone = Milestone::with('project', 'payment')->findOrFail($id);

        if (! $milestone->isPaid()) {
            return redirect()->back()->with('error', get_phrase('Please complete the payment to access the invoice.'));
        }

        $page_data['milestone']       = $milestone;
        $page_data['invoice'] = $milestone->payment;

        return view('backend::milestones.invoice', $page_data);
    }
}
