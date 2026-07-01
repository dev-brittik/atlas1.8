<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $query = Project::query()->with(['product', 'in_charge', 'customer', 'milestones']);

        if (request()->has('search') && request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        if (request()->has('status') && request('status') && request('status') != 'all') {
            $query->where('status', request('status'));
        }

        if (is_customer()) {
            $query->where('customer_id', auth()->user()->id);
        } elseif (is_authority()) {
            $query->where('incharge_user', auth()->user()->id);
        }

        $page_data['projects'] = $query->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::projects.index', $page_data);
    }

    public function create()
    {
        $users = User::with('role')
            ->whereHas('role', fn($q) => $q->whereIn('slug', ['customer', 'staff']))
            ->get()
            ->groupBy(fn($user) => $user->role->slug);

        $page_data['customers'] = $users->get('customer', collect());
        $page_data['staffs']    = $users->get('staff', collect());

        return view('backend::projects.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'         => 'required|string',
            'slug'          => 'required|string',
            'customer_id'   => 'nullable|exists:users,id',
            'incharge_user' => 'nullable|exists:users,id',
            'budget'        => 'required|numeric',
            'timeline'      => 'nullable|string',
            'description'   => 'nullable|string',
            'status'        => 'nullable|string|in:pending,in-progress,completed,archived',
            'attachment'    => 'nullable|file|mimes:jpg,png,svg,webp,pdf,doc,txt,docx',
        ]);

        $validated['code']       = Str::random(10);
        $validated['attachment'] = FileUploader::upload($request->attachment, 'projects/attachment');

        Project::create($validated);
        return to_route('projects')->with('success', get_phrase('Project has been created.'));
    }

    public function show($slug, $code)
    {
        $page_data['project'] = Project::with(['product', 'customer', 'in_charge', 'milestones'])->where('slug', $slug)->where('code', $code)->firstOrFail();
        return view('backend::projects.show', $page_data);
    }

    public function edit($slug, $code)
    {
        $users = User::with('role')
            ->whereHas('role', fn($q) => $q->whereIn('slug', ['customer', 'staff']))
            ->get()
            ->groupBy(fn($user) => $user->role->slug);

        $page_data['customers'] = $users->get('customer', collect());
        $page_data['staffs']    = $users->get('staff', collect());
        $page_data['project']   = Project::where('code', $code)->where('slug', $slug)->firstOrFail();

        return view('backend::projects.edit', $page_data);
    }

    public function update(Request $request, $slug, $code)
    {
        $project = Project::where('code', $code)->where('slug', $slug)->firstOrFail();

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'         => 'required|string',
            'slug'          => 'required|string',
            'customer_id'   => 'nullable|exists:users,id',
            'incharge_user' => 'nullable|exists:users,id',
            'budget'        => 'required|numeric',
            'timeline'      => 'nullable|string',
            'description'   => 'nullable|string',
            'status'        => 'nullable|string|in:pending,in-progress,completed,archived',
            'attachment'    => 'nullable|file|mimes:jpg,png,svg,webp,pdf,doc,txt,docx',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = FileUploader::upload($request->attachment, 'projects/attachment');
        }

        $project->update($validated);
        return to_route('projects')->with('success', get_phrase('Project has been updated.'));
    }

    public function delete($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->back()->with('success', get_phrase('Project has been deleted.'));
    }
}
