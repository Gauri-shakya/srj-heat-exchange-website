<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GeneralCrudController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'about'])->name('about');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product-category/{category}', [ProductController::class, 'category'])->name('products.category');

Route::get('/replacement-parts', [ProductController::class, 'replacementParts'])->name('replacement-parts');
Route::get('/replacement-parts/{brand}', [ProductController::class, 'replacementBrand'])->name('replacement-brand');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/category/{category}', [BlogController::class, 'category'])->name('blog.category');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [DashboardController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [DashboardController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [DashboardController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class)->except(['show']);
    // Product Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Blogs
    Route::resource('blogs', AdminBlogController::class)->except(['show']);

    // Testimonials
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    // Sliders
    Route::resource('sliders', SliderController::class)->except(['show']);

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // Contacts / Enquiries
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

    // Services
    Route::get('services', [GeneralCrudController::class, 'services'])->name('services.index');
    Route::get('services/create', [GeneralCrudController::class, 'createService'])->name('services.create');
    Route::post('services', [GeneralCrudController::class, 'storeService'])->name('services.store');
    Route::get('services/{service}/edit', [GeneralCrudController::class, 'editService'])->name('services.edit');
    Route::put('services/{service}', [GeneralCrudController::class, 'updateService'])->name('services.update');
    Route::delete('services/{service}', [GeneralCrudController::class, 'destroyService'])->name('services.destroy');

    // FAQs
    Route::get('faqs', [GeneralCrudController::class, 'faqs'])->name('faqs.index');
    Route::get('faqs/create', [GeneralCrudController::class, 'createFaq'])->name('faqs.create');
    Route::post('faqs', [GeneralCrudController::class, 'storeFaq'])->name('faqs.store');
    Route::get('faqs/{faq}/edit', [GeneralCrudController::class, 'editFaq'])->name('faqs.edit');
    Route::put('faqs/{faq}', [GeneralCrudController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('faqs/{faq}', [GeneralCrudController::class, 'destroyFaq'])->name('faqs.destroy');

    // Clients
    Route::get('clients', [GeneralCrudController::class, 'clients'])->name('clients.index');
    Route::get('clients/create', [GeneralCrudController::class, 'createClient'])->name('clients.create');
    Route::post('clients', [GeneralCrudController::class, 'storeClient'])->name('clients.store');
    Route::delete('clients/{client}', [GeneralCrudController::class, 'destroyClient'])->name('clients.destroy');

    // Team
    Route::get('team', [GeneralCrudController::class, 'team'])->name('team.index');
    Route::get('team/create', [GeneralCrudController::class, 'createTeam'])->name('team.create');
    Route::post('team', [GeneralCrudController::class, 'storeTeam'])->name('team.store');
    Route::delete('team/{member}', [GeneralCrudController::class, 'destroyTeam'])->name('team.destroy');

    // Blog Categories
    Route::get('blog-categories', [GeneralCrudController::class, 'blogCategories'])->name('blog-categories.index');
    Route::post('blog-categories', [GeneralCrudController::class, 'storeBlogCategory'])->name('blog-categories.store');
    Route::delete('blog-categories/{category}', [GeneralCrudController::class, 'destroyBlogCategory'])->name('blog-categories.destroy');

    // Replacement Brands
    Route::get('brands', [GeneralCrudController::class, 'brands'])->name('brands.index');
    Route::get('brands/create', [GeneralCrudController::class, 'createBrand'])->name('brands.create');
    Route::post('brands', [GeneralCrudController::class, 'storeBrand'])->name('brands.store');
    Route::delete('brands/{brand}', [GeneralCrudController::class, 'destroyBrand'])->name('brands.destroy');
});
