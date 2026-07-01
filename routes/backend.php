<?php

use App\Http\Controllers\Backend\ArticleController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\CaseStudyController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\HtmlBlockController;
use App\Http\Controllers\Backend\MilestoneController;
use App\Http\Controllers\Backend\MyProfileController;
use App\Http\Controllers\Backend\PackageController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\PageSeoController;
use App\Http\Controllers\Backend\PermissionController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\ProjectRecourseController;
use App\Http\Controllers\Backend\PurchaseHistoryController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\TopicController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\WebinarController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'check.permission'])->group(function () {

    // dashboard
    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
    });

    // users
    Route::controller(UserController::class)->group(function () {
        Route::get('users', 'index')->name('users');
        Route::get('users/create', 'create')->name('users.create');
        Route::post('users/create', 'store')->name('users.store');

        Route::get('users/edit/{id}', 'edit')->name('users.edit');
        Route::post('users/update/{id}', 'update')->name('users.update');
        Route::get('users/delete/{id}', 'delete')->name('users.delete');
    });

    // roles
    Route::controller(RoleController::class)->group(function () {
        Route::get('roles', 'index')->name('roles');
        Route::get('roles/create', 'create')->name('roles.create');
        Route::post('roles/create', 'store')->name('roles.store');

        Route::get('roles/edit/{id}', 'edit')->name('roles.edit');
        Route::post('roles/update/{id}', 'update')->name('roles.update');
        Route::get('roles/delete/{id}', 'delete')->name('roles.delete');
    });

    // permissions
    Route::controller(PermissionController::class)->group(function () {
        Route::get('permissions', 'index')->name('permissions');
        Route::get('permissions/create', 'create')->name('permissions.create');
        Route::post('permissions/create', 'store')->name('permissions.store');

        Route::get('permissions/edit/{id}', 'edit')->name('permissions.edit');
        Route::post('permissions/update/{id}', 'update')->name('permissions.update');
        Route::get('permissions/delete/{id}', 'delete')->name('permissions.delete');
    });

    // products
    Route::controller(ProductController::class)->group(function () {
        Route::get('manage-products', 'index')->name('manage.products');
        Route::get('manage-products/create', 'create')->name('manage.products.create');
        Route::post('manage-products/create', 'store')->name('manage.products.store');

        Route::get('manage-products/sort', 'sort')->name('manage.products.sort');
        Route::post('manage-products/sort/update', 'sort_update')->name('manage.products.sort.update');

        Route::get('manage-products/{slug}', 'show')->name('manage.products.show');
        Route::get('manage-products/edit/{id}', 'edit')->name('manage.products.edit');
        Route::post('manage-products/update/{id}', 'update')->name('manage.products.update');
        Route::get('manage-products/delete/{id}', 'delete')->name('manage.products.delete');

        Route::get('manage-products/toggle/{id?}/{type?}', 'toggle')->name('manage.products.toggle');
    });

    // product topics
    Route::controller(TopicController::class)->group(function () {
        Route::get('topics/create', 'create')->name('topics.create');
        Route::post('topics/create', 'store')->name('topics.store');

        Route::get('topics/edit/{id}', 'edit')->name('topics.edit');
        Route::post('topics/update/{id}', 'update')->name('topics.update');
        Route::get('topics/delete/{id}', 'delete')->name('topics.delete');

        Route::get('topics/sort', 'sort')->name('topics.sort');
        Route::post('topics/sort/update', 'sort_update')->name('topics.sort.update');
    });

    // product articles
    Route::controller(ArticleController::class)->group(function () {
        Route::get('articles/create', 'create')->name('articles.create');
        Route::post('articles/create', 'store')->name('articles.store');

        Route::get('articles/sort', 'sort')->name('articles.sort');
        Route::post('articles/sort/update', 'sort_update')->name('articles.sort.update');

        Route::get('articles/{slug}', 'show')->name('articles.show');
        Route::get('articles/edit/{id}', 'edit')->name('articles.edit');
        Route::post('articles/update/{id}', 'update')->name('articles.update');
        Route::get('articles/delete/{id}', 'delete')->name('articles.delete');
        Route::post('articles/update/contents/{id}', 'update_content')->name('articles.update.content');
    });

    // blog categories
    Route::controller(BlogCategoryController::class)->group(function () {
        Route::get('blog-categories', 'index')->name('blog.categories');
        Route::get('blog-categories/create', 'create')->name('blog.categories.create');
        Route::post('blog-categories/create', 'store')->name('blog.categories.store');

        Route::get('blog-categories/{slug}', 'show')->name('blog.categories.show');
        Route::get('blog-categories/edit/{id}', 'edit')->name('blog.categories.edit');
        Route::post('blog-categories/update/{id}', 'update')->name('blog.categories.update');
        Route::get('blog-categories/delete/{id}', 'delete')->name('blog.categories.delete');
    });

    // manage blogs
    Route::controller(BlogController::class)->group(function () {
        Route::get('manage-blogs', 'index')->name('manage.blogs');
        Route::get('manage-blogs/create', 'create')->name('manage.blogs.create');
        Route::post('manage-blogs/create', 'store')->name('manage.blogs.store');

        Route::get('manage-blogs/{slug}', 'show')->name('manage.blogs.show');
        Route::get('manage-blogs/edit/{id}', 'edit')->name('manage.blogs.edit');
        Route::post('manage-blogs/update/{id}', 'update')->name('manage.blogs.update');
        Route::get('manage-blogs/delete/{id}', 'delete')->name('manage.blogs.delete');
        Route::get('manage-blogs/toggle/{id?}/', 'toggle')->name('manage.blogs.toggle');
    });

    // manage projects
    Route::controller(ProjectController::class)->group(function () {
        Route::get('projects', 'index')->name('projects');
        Route::get('projects/create', 'create')->name('projects.create');
        Route::post('projects/create', 'store')->name('projects.store');

        Route::get('projects/{slug}/{code}', 'show')->name('projects.show');
        Route::get('projects/edit/{slug}/{code}', 'edit')->name('projects.edit');
        Route::post('projects/update/{slug}/{code}', 'update')->name('projects.update');
        Route::get('projects/delete/{id}', 'delete')->name('projects.delete');
    });

    // manage milestones
    Route::controller(MilestoneController::class)->group(function () {
        Route::get('milestones/create', 'create')->name('milestones.create');
        Route::post('milestones/create', 'store')->name('milestones.store');

        Route::get('milestones/edit/{id}', 'edit')->name('milestones.edit');
        Route::post('milestones/update/{id}', 'update')->name('milestones.update');
        Route::get('milestones/delete/{id}', 'delete')->name('milestones.delete');
        Route::get('milestones/invoice/{id}', 'invoice')->name('milestones.invoice');
    });

    // manage project resources
    Route::controller(ProjectRecourseController::class)->group(function () {
        Route::get('projects/{project_id}/resources/create/', 'create')->name('projects.resources.create');
        Route::post('projects/{project_id}/resources/store/', 'store')->name('projects.resources.store');
        Route::get('projects/{project_id}/resources/delete/{id}', 'delete')->name('projects.resources.delete');
        Route::get('projects/{project_id}/resources/download/{file_name}', 'download')->name('projects.resources.download');
    });

    // manage pages
    Route::controller(PageController::class)->group(function () {
        Route::get('pages', 'index')->name('pages');
        Route::get('pages/create', 'create')->name('pages.create');
        Route::post('pages/create', 'store')->name('pages.store');

        Route::get('pages/edit/{id}', 'edit')->name('pages.edit');
        Route::post('pages/update/{id}', 'update')->name('pages.update');
        Route::get('pages/delete/{id}', 'delete')->name('pages.delete');

        Route::get('pages/builder/{slug}/', 'builder')->name('pages.builder');
        Route::post('pages/builder/{slug}/store', 'builder_store')->name('pages.builder.store');
        Route::post('pages/builder/fetch-reference', 'fetch_reference')->name('pages.fetch.reference');
    });

    // page seo
    Route::controller(PageSeoController::class)->group(function () {
        Route::get('pages/{slug}/seo', 'index')->name('pages.seo');
        Route::post('pages/{slug}/seo/update', 'update')->name('pages.seo.update');
    });

    // manage html blocks
    Route::controller(HtmlBlockController::class)->group(function () {
        Route::get('html-blocks', 'index')->name('html.blocks');
        Route::get('html-blocks/create', 'create')->name('html.blocks.create');
        Route::post('html-blocks/create', 'store')->name('html.blocks.store');

        Route::get('html-blocks/edit/{id}', 'edit')->name('html.blocks.edit');
        Route::post('html-blocks/update/{id}', 'update')->name('html.blocks.update');
        Route::get('html-blocks/delete/{id}', 'delete')->name('html.blocks.delete');
        Route::get('fetch/html-blocks/', 'fetch_block')->name('fetch.html.blocks');
    });

    // manage services
    Route::controller(ServiceController::class)->group(function () {
        Route::get('services', 'index')->name('services');
        Route::get('services/create', 'create')->name('services.create');
        Route::post('services/create', 'store')->name('services.store');

        Route::get('services/edit/{id}', 'edit')->name('services.edit');
        Route::post('services/update/{id}', 'update')->name('services.update');
        Route::get('services/delete/{id}', 'delete')->name('services.delete');
    });

    // manage packages
    Route::controller(PackageController::class)->group(function () {
        Route::get('packages', 'index')->name('packages');
        Route::get('packages/create', 'create')->name('packages.create');
        Route::post('packages/create', 'store')->name('packages.store');

        Route::get('packages/{id}', 'show')->name('packages.show');
        Route::get('packages/edit/{id}', 'edit')->name('packages.edit');
        Route::post('packages/update/{id}', 'update')->name('packages.update');
        Route::get('packages/delete/{id}', 'delete')->name('packages.delete');
        Route::post('packages/include/services/{id}', 'include_services')->name('packages.include.services');
    });

    // case studies
    Route::controller(CaseStudyController::class)->group(function () {
        Route::get('case-studies', 'index')->name('case.studies');
        Route::get('case-studies/create', 'create')->name('case.studies.create');
        Route::post('case-studies/create', 'store')->name('case.studies.store');

        Route::get('case-studies/edit/{slug}', 'edit')->name('case.studies.edit');
        Route::post('case-studies/update/{id}', 'update')->name('case.studies.update');
        Route::get('case-studies/delete/{id}', 'delete')->name('case.studies.delete');
    });

    // purchase history
    Route::controller(PurchaseHistoryController::class)->group(function () {
        Route::get('purchase-history', 'index')->name('purchase.history');
        Route::get('purchase-history/invoice/{invoice}', 'invoice')->name('purchase.history.invoice');
    });

    // webinars
    Route::controller(WebinarController::class)->group(function () {
        Route::get('manage-webinars', 'index')->name('manage.webinars');
        Route::get('manage-webinars/create', 'create')->name('manage.webinars.create');
        Route::post('manage-webinars/store', 'store')->name('manage.webinars.store');

        Route::get('manage-webinars/edit/{id}', 'edit')->name('manage.webinars.edit');
        Route::post('manage-webinars/update/{id}', 'update')->name('manage.webinars.update');
        Route::get('manage-webinars/delete/{id}', 'delete')->name('manage.webinars.delete');
    });

    // profile
    Route::controller(MyProfileController::class)->group(function () {
        Route::get('my-profile', 'index')->name('my.profile');
        Route::post('my-profile/update', 'update')->name('my.profile.update');
    });

    // webinars
    Route::controller(SettingsController::class)->group(function () {
        Route::get('system-settings', 'index')->name('system.settings');
        Route::post('system-settings', 'update_system_settings')->name('system.settings');

        Route::get('website-settings', 'website_settings')->name('website.settings');
        Route::post('website-settings', 'update_website_settings')->name('website.settings');

        Route::get('temp', 'temp')->name('temp');
        Route::post('temp', 'temp_update')->name('temp.update');
        Route::get('temp/delete/{id}', 'temp_delete')->name('temp.delete');
    });
});
