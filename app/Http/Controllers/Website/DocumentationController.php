<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\DomContentService;
use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    public function index()
    {
        $page_data['products'] = Product::with('articles')
            ->where('products.status', 1)
            ->where('products.is_doc_visible', 1)
            ->orderBy('order', 'asc')
            ->paginate(12);

        return view('website::documentation.index', $page_data);
    }

    public function show($product, $article = null)
    {
        $product = Product::with([
            'articles',

            'topics'          => fn($q1)          => $q1->where('status', 1)
                ->whereHas('articles', fn($q2) => $q2->where('status', 1))
                ->orderBy('order'),

            'topics.articles' => fn($q3) => $q3->where('status', 1),
        ])
            ->where('products.slug', $product)
            ->where('products.status', 1)
            ->where('products.is_doc_visible', 1)
            ->firstOrFail();

        $selected_article = $article
        ? $product->articles()->where('articles.slug', $article)->firstOrFail()
        : $product->topics->flatMap->articles->first();

        if(!$selected_article){
            abort(404);
        }

        $page_data['product']          = $product;
        $page_data['selected_article'] = $selected_article;
        $page_data['headings']         = DomContentService::extractHeadings($selected_article->content);


        return view('website::documentation.show', $page_data);
    }

}
