<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Product;
use App\Models\Topic;
use App\Services\DomContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function create()
    {
        $page_data['topics']     = Topic::where('product_id', request()->query('product'))->get();
        $page_data['topic_slug'] = request()->query('topic');

        return view('backend::article.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'product_id' => 'required|integer',

            'title'      => ['required', 'string',
                function ($attribute, $value, $fail) use ($request) {
                    $product = Product::with('articles')->find($request->product_id);
                    if ($product->articles()->where('articles.title', $value)->exists()) {
                        $fail(get_phrase('The title has already been taken for this product.'));
                    }
                },
            ],

            'slug'       => ['required', 'string',
                function ($attribute, $value, $fail) use ($request) {
                    $product = Product::with('articles')->find($request->product_id);
                    if ($product->articles()->where('articles.slug', $value)->exists()) {
                        $fail(get_phrase('The slug has already been taken for this product.'));
                    }
                },
            ],

            'topic_id'   => 'required|exists:topics,id',
            'status'     => 'required|boolean',
        ]);

        Article::create($validated);
        return redirect()->back()->with('success', get_phrase('Article has been created'));
    }

    public function show($slug)
    {
        $page_data['article'] = Article::where('slug', $slug)->firstOrFail();
        return view('backend::article.show', $page_data);
    }

    public function edit($id)
    {
        $page_data['article']    = Article::findOrFail($id);
        $page_data['topics']     = Topic::where('product_id', request()->query('product'))->get();
        $page_data['topic_slug'] = request()->query('topic');

        return view('backend::article.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'    => ['required', 'string',
                function ($attribute, $value, $fail) use ($request, $id) {
                    $product = Product::with('articles')->find($request->product_id);
                    if ($product->articles()->where('articles.title', $value)->whereNot('articles.id', $id)->exists()) {
                        $fail(get_phrase('The title has already been taken for this product.'));
                    }
                },
            ],

            'slug'     => ['required', 'string',
                function ($attribute, $value, $fail) use ($request, $id) {
                    $product = Product::with('articles')->find($request->product_id);
                    if ($product->articles()->where('articles.slug', $value)->whereNot('articles.id', $id)->exists()) {
                        $fail(get_phrase('The slug has already been taken for this product.'));
                    }
                },
            ],

            'topic_id' => 'required|exists:topics,id',
            'status'   => 'required|boolean',
        ]);

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "articles/{$article->slug}", true);
        }

        $article->update($validated);
        return redirect()->back()->with('success', get_phrase('Article has been updated'));
    }

    public function delete($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->back()->with('success', get_phrase('Article has been deleted'));
    }

    public function update_content(Request $request, $id)
    {
        $article = Article::with(['topic', 'topic.product'])->findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "articles/{$article->topic->product->slug}/{$article->slug}", true);
        }

        $article->update($validated);

        return redirect()->back()->with('success', get_phrase('Article has been updated'));
    }

    public function sort()
    {
        $page_data['articles'] = Article::where('topic_id', request()->query('topic_id'))->orderBy('order', 'asc')->get();
        return view('backend::article.sort', $page_data);
    }

    public function sort_update(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:articles,id'
        ]);

        foreach ($validated['ids'] as $key => $id) {
            Article::where('id', $id)->update(['order' => $key++]);
        }

        return response()->json([
            'success' => get_phrase('Changes has been saved.'),
            'reload' => true
        ]);
    }
}
