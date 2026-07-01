<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HtmlBlock;
use App\Services\DomContentService;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class HtmlBlockController extends Controller
{
    public function index()
    {
        $html_block = HtmlBlock::query();

        if (request()->has('search') && request('search')) {
            $html_block->where('title', 'like', '%' . request('search') . '%');
        }

        foreach (HtmlBlock::get() as $block) {
            $block->update(['content' => DomContentService::removeSourceSet($block->content)]);
        }

        $page_data['html_blocks'] = $html_block->orderBy('title', 'asc')->paginate(21)->appends(request()->query());
        return view('backend::html_blocks.index', $page_data);
    }

    public function create()
    {
        return view('backend::html_blocks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|unique:html_blocks,title',
            'content'   => 'required|string',
            'thumbnail' => 'required|file|mimes:png,jpg,webp',
        ]);

        $validated['content']   = DomContentService::fixImagePaths($request->content);
        $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'html_blocks');

        HtmlBlock::create($validated);
        return redirect()->back()->with('success', get_phrase('Html block has been created.'));
    }

    public function edit($id)
    {
        $page_data['block'] = HtmlBlock::findOrFail($id);
        return view('backend::html_blocks.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $block = HtmlBlock::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'required|string|unique:html_blocks,title,' . $id,
            'content'   => 'required|string',
            'thumbnail' => 'nullable|file|mimes:png,jpg,webp',
        ]);

        $validated['content'] = DomContentService::fixImagePaths($request->content);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'html_blocks');
        }

        $block->update($validated);
        return redirect()->back()->with('success', get_phrase('Html block has been updated.'));
    }

    public function delete($id)
    {
        $block = HtmlBlock::findOrFail($id);
        $block->delete();

        return redirect()->back()->with('success', get_phrase('Html block has been deleted.'));
    }
    public function fetch_block(Request $request)
    {
        $block = HtmlBlock::find($request->block_id);

        if (! $block) {
            return response()->json([
                'success' => false,
                'message' => 'Block not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $block->content,
        ]);
    }
}