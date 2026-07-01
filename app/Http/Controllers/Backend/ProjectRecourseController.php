<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ProjectRecourseController extends Controller
{
    public function create($project_id)
    {
        $page_data['project'] = Project::findOrFail($project_id);
        return view('backend::resources.create', $page_data);
    }

    public function store(Request $request, $project_id)
    {
        $project = Project::findOrFail($project_id);

        $validated = $request->validate([
            'resources'   => 'required|array',
            'resources.*' => 'required|file|mimes:png,jpg,jpeg,webp,pdf,doc,docx,ppt,pptx,txt|max:2048',
        ], [
            'resources.*.mimes' => 'Only image and document files are allowed.',
            'resources.*.max'   => 'Each file must be under 2MB.',
        ]);

        $existing_files = $project->resources ?? [];

        $uploaded_files = [];
        $skipped_files  = [];

        foreach ($validated['resources'] as $file) {
            $file_name = slugify(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

            if (array_key_exists($file_name, $existing_files)) {
                $skipped_files[] = $file->getClientOriginalName();
                continue;
            }

            $uploaded_files[$file_name] = FileUploader::upload($file, 'projects/resources', 1000, 1000);
        }

        if (! count($uploaded_files)) {
            return redirect()->back()->with('error', get_phrase('Files are already exists.'));
        }

        $files = array_merge($existing_files, $uploaded_files);
        $project->update(['resources' => $files]);

        $message = get_phrase('Resource files have been uploaded.');
        if (count($skipped_files)) {
            $message .= ' ' . get_phrase('Some files were skipped because they already exist.');
        }

        return redirect()->back()->with('success', get_phrase($message));
    }

    public function download($project_id, $file_name)
    {
        $project = Project::findOrFail($project_id);

        $files = $project->resources ?? [];
        if (! array_key_exists($file_name, $files) || ! file_exists(public_path($files[$file_name]))) {
            dd('File not found', public_path($files[$file_name]));
        }

        return Response::download(public_path($files[$file_name]));
    }

    public function delete($project_id, $file_name)
    {
        $project = Project::findOrFail($project_id);

        $files = $project->resources ?? [];
        if (array_key_exists($file_name, $files)) {
            remove_file($files[$file_name]);
            unset($files[$file_name]);
        }

        $project->update(['resources' => $files]);

        return redirect()->back()->with('success', get_phrase('File has been deleted.'));
    }
}
