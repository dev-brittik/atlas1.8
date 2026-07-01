<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Currency;
use App\Models\HtmlBlock;
use App\Models\Package;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Timezone;
use App\Models\Topic;
use App\Models\User;
use App\Models\Milestone;
use App\Models\PurchaseHistory;
use App\Services\DomContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        // $products         = $this->uploadProductsData();
        // $topics           = $this->uploadTopicsData();
        // $articles         = $this->uploadArticlesData();
        // $services         = $this->uploadServicesData();
        // $service_packages = $this->uploadServicePackagesData();
        // $currencies       = $this->uploadCurrenciesData();
        // $timezones        = $this->uploadTimezoneData();
        // $settings         = $this->uploadSettingsData();
        // $users            = $this->uploadUsersData();
        // $projects         = $this->uploadProjectsData();
        // $blog_categories  = $this->uploadBlogCategoriesData();
        // $blogs            = $this->uploadBlogsData();
        // $html_blocks      = $this->uploadHtmlBlocksData();
        // $pages            = $this->uploadPagesData();
        // $files            = $this->uploadFilesData();
        // $milestonts       = $this->uploadMilestonesData();
        // $payment_histories   = $this->uploadPaymentHistoriesData();
    }

    public function uploadProductsData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $products = DB::connection('old')->table('products')->get();

        foreach ($products as $product) {
            Product::create([
                'title'       => $product->name,
                'slug'        => Str::slug($product->name),
                'sub_title'   => $product->sub_title,
                'description' => $product->excerpt,
                'price'       => $product->price,
                'directory'   => $product->directory,
                'color'       => $product->color_code,
                'status'      => $product->visibility,
            ]);
        }

        echo "Products data uploaded<br>";
    }

    public function uploadTopicsData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $topics = DB::connection('old')->table('topics')->get();

        foreach ($topics as $topic) {
            $old_product = DB::connection('old')->table('products')->where('id', $topic->product_id)->first();
            $new_product = Product::where('slug', $old_product->slug)->first();

            Topic::create([
                'title'       => $topic->topic,
                'slug'        => Str::slug($topic->topic),
                'product_id'  => $new_product->id,
                'description' => $topic->summary,
                'order'       => $topic->order,
                'status'      => $topic->visibility,
            ]);
        }

        echo "Topics data uploaded.<br>";
    }

    public function uploadArticlesData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $articles = DB::connection('old')->table('articles')->get();

        foreach ($articles as $article) {
            $old_topic   = DB::connection('old')->table('topics')->where('id', $article->topic_id)->first();
            $old_product = DB::connection('old')->table('products')->where('id', $article->product_id)->first();

            $new_product = Product::where('slug', $old_product->slug)->first();
            $new_topic   = Topic::where('title', $old_topic->topic)->where('product_id', $new_product->id)->first();

            Article::create([
                'title'    => $article->article,
                'slug'     => Str::slug($article->article),
                'topic_id' => $new_topic->id,
                'order'    => $article->order,
                'status'   => $article->visibility,
            ]);
        }

        $documentations = DB::connection('old')->table('documentations')->get();

        $count = 0;

        foreach ($documentations as $documentation) {
            $doc_article = DB::connection('old')->table('articles')->where('id', $documentation->article_id)->first();

            if ($doc_article) {
                $doc_topic = DB::connection('old')->table('topics')->where('id', $doc_article->topic_id)->first();

                if ($doc_topic) {
                    $doc_product = DB::connection('old')->table('products')->where('id', $doc_topic->product_id)->first();

                    if ($doc_product) {
                        $article = Article::where('title', $doc_article->article)
                            ->whereHas('topic', function($q1) use ($doc_topic, $doc_product) {
                                $q1->where('title', $doc_topic->topic)
                                    ->whereHas('product', function($q2) use ($doc_product) {
                                        $q2->where('title', $doc_product->name);
                                    });
                            })
                            ->first();

                        if($article){
                            $doc = DomContentService::processContent($documentation->documentation, null, true);
                            $doc = DomContentService::updateDocImgPath($doc);
                            $article->update(['content' => $doc]);
                        }
                    }
                }
            }
        }

        echo "Articles data uploaded.<br>";
    }

    public function uploadServicesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $services     = DB::connection('backup')->table('services')->get();

        foreach ($services as $service) {
            Service::create(
                [
                    'title'       => $service->title,
                    'price'       => $service->price,
                    'description' => $service->description,
                ]
            );
        }

        echo "Services data uploaded<br>";
    }

    public function uploadServicePackagesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $packages      = DB::connection('old')->table('service_packages')->get();
        $packages_data = $services_arr = [];

        foreach ($packages as $package) {
            $services     = json_decode($package->services, true);
            $services_arr = array_column($services, 'feature');

            $insert_package = Package::create(
                [
                    'title'      => $package->name,
                    'slug'       => Str::slug($package->name),
                    'price'      => $package->price,
                    'discount'   => $package->discounted_price,
                    'status'     => $package->visibility,
                ]
            );

            $service_ids = Service::whereIn('title', $services_arr)->pluck('id')->toArray();

            $insert_package->services()->attach($service_ids);
        }

        echo "Packages data uploaded<br>";
    }

    public function uploadCurrenciesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $currencies = DB::connection('backup')->table('currencies')->get();
        foreach ($currencies as $currency) {
            Currency::create([
                'title'  => $currency->title,
                'code'   => $currency->code,
                'symbol' => $currency->symbol,
            ]);
        }

        echo 'Currencies data uploaded.<br>';
    }

    public function uploadTimezoneData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $timezones = DB::connection('backup')->table('timezones')->get();

        foreach ($timezones as $timezone) {
            Timezone::create([
                'title' => $timezone->title,
                'gmt'   => $timezone->gmt,
            ]);
        }

        echo 'Timezone data uploaded.<br>';
    }

    public function uploadSettingsData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $settings = DB::connection('backup')->table('settings')->get();

        foreach ($settings as $setting) {
            Setting::create([
                'type'  => $setting->type,
                'value' => $setting->value,
            ]);
        }

        echo 'Setting data uploaded.<br>';
    }

    public function uploadUsersData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $users = DB::connection('old')->table('users')->get();

        foreach ($users as $user) {
            User::create([
                'name'     => $user->name,
                'email'    => $user->email,
                'password' => $user->password,
                'role_id'  => 3,
                'photo'    => $user->thumbnail,
                'phone'    => $user->phone,
                'status'   => $user->status,
            ]);
        }

        echo 'Users data uploaded.<br>';
    }

    public function uploadProjectsData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $projects = DB::connection('old')->table('projects')->get();

        foreach ($projects as $project) {
            $user     = DB::connection('old')->table('users')->where('id', $project->user_id)->first();
            $old_user = DB::connection('old')->table('users')->where('id', $user->id)->first();
            $new_user = User::where('email', $old_user->email)->first();

            $project_data = [
                'title'         => $project->title,
                'slug'          => Str::slug($project->title),
                'code'          => Str::random(10),
                'incharge_user' => 4,
                'customer_id'   => $new_user->id,
                'description'   => $project->description,
                'budget'        => $project->project_price,
                'resources'     => null,
                'status'        => $project->status == 'active' ? 'in-progress' : ($project->status == 'archive' ? 'archived' : 'pending'),
            ];

            Project::create($project_data);
        }

        echo "Projects data uploaded.<br>";
    }

    public function uploadBlogCategoriesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $blog_categories = DB::connection('backup')->table('blog_categories')->get();

        foreach ($blog_categories as $category) {
            BlogCategory::create([
                'title' => $category->title,
                'slug'  => slugify($category->title),
            ]);
        }

        echo "Blog categories data uploaded.<br>";
    }

    public function uploadBlogsData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $blogs = DB::connection('backup')->table('blogs')->get();
        foreach ($blogs as $blog) {
            Blog::create([
                'title'             => $blog->title,
                'slug'              => slugify($blog->title),
                'author_id'         => $blog->author_id,
                'category_id'       => $blog->category_id,
                'read_time'         => $blog->read_time,
                'short_description' => $blog->short_description,
                'tags'              => $blog->tags,
                'content'           => $blog->content,
                'thumbnail'         => $blog->thumbnail,
                'banner'            => $blog->banner,
                'is_featured'       => $blog->is_featured,
                'is_commentable'    => $blog->is_commentable,
                'status'            => $blog->status,
            ]);
        }

        echo "Blogs data uploaded.<br>";
    }

    public function uploadHtmlBlocksData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $blocks = DB::connection('backup')->table('html_blocks')->get();

        foreach ($blocks as $key => $block) {
            HtmlBlock::create([
                'title'     => $block->title,
                'content'   => DomContentService::removeSourceSet($block->content),
                'thumbnail' => $block->thumbnail,
            ]);
        }

        echo "Html data uploaded.<br>";
    }

    public function uploadPagesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $pages = DB::connection('backup')->table('pages')->get();

        foreach ($pages as $key => $page) {
            Page::create([
                'title'          => $page->title,
                'slug'           => $page->slug,
                'route'          => $page->route,
                'reference_type' => $page->reference_type,
                'reference_id'   => $page->reference_id,
                'is_html_block'  => $page->is_html_block,
                'description'    => $page->description,
            ]);
        }

        echo "Pages data uploaded.<br>";
    }

    public function uploadFilesData()
    {
        config(['database.connections.backup.database' => 'creativeitem_backup']);
        $files = DB::connection('backup')->table('files')->get();

        config(['database.connections.mysql.database' => 'creativeitem_new']);
        foreach ($files as $key => $file) {
            DB::connection('mysql')->table('files')->insert([
                'name' => $file->name,
                'type' => $file->type,
            ]);
        }

        echo "Files data uploaded.<br>";
    }

    public function uploadMilestonesData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $milestones = DB::connection('old')->table('payment_milestones')->get();

        foreach ($milestones as $milestone) {

            $old_project = DB::connection('old')->table('projects')->where('id', $milestone->project_id)->first();

            if($old_project){
                $new_project = Project::where('title', $old_project->title)->first();

                if($new_project){
                    Milestone::create([
                        'title' => $milestone->title ?? 'undefined',
                        'project_id' => $new_project->id,
                        'amount' => $milestone->amount,
                        'status' => $milestone->status,
                    ]);
                }
            }
        }

        echo "Milestones data uploaded.<br>";
    }

    public function uploadPaymentHistoriesData()
    {
        config(['database.connections.old.database' => 'creativeitem_old_live']);
        $histories = DB::connection('old')->table('payment_milestones')->whereNotNull('transaction_keys')->get();

        // echo '<pre>';
        $count = 1;

        foreach ($histories as $milestone) {
            $old_project = DB::connection('old')->table('projects')->where('id', $milestone->project_id)->first();

            if($old_project){
                $new_project = Project::where('title', $old_project->title)->first();

                if($new_project){

                    $old_user = DB::connection('old')->table('users')->where('id', $milestone->user_id)->first();
                    $new_user = User::where('email', $old_user->email)->first();

                    if($new_user){
                        $new_milestone = Milestone::where('project_id', $new_project->id)->where('title', $milestone->title)->first();

                        if($new_milestone){
                            $data['invoice'] = Str::random(15);
                            $data['user_id'] = $new_user->id;
                            $data['reference_type'] = "App\\Models\\Milestone";
                            $data['currency_id'] = get_settings('currency');
                            $data['gateway_id'] = 2;
                            $data['payable_amount'] = $milestone->amount;
                            $data['transaction_details'] = $milestone->transaction_keys;

                            $reference['id'] = $milestone->id;
                            $reference['title'] = $milestone->title;
                            $reference['price'] = $milestone->amount;
                            $reference['discount'] = 0;
                            $reference['sub_title'] = '';

                            $data['references_items'] = $reference;

                            $payment = PurchaseHistory::where('id', $count)->update($data);
                            Milestone::where('project_id', $new_project->id)->where('id', $new_milestone->id)->update(['payment_id' => $count]);

                            $count += 1;
                        }
                    }
                }
            }
        }

        echo "Milestones data uploaded.<br>";
    }

}
