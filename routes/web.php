<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\FactoryImageController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Site\CompanyController as SiteCompanyController;
use App\Http\Controllers\Site\FaqController as SiteFaqController;
use App\Http\Controllers\Site\HomeController as SiteHomeController;
use App\Http\Controllers\Site\IndustryController as SiteIndustryController;
use App\Http\Controllers\Site\ProcessController as SiteProcessController;
use App\Http\Controllers\Site\ProductController as SiteProductController;
use App\Http\Controllers\Site\ServiceController as SiteServiceController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteHomeController::class, 'index'])->name('site.home');
Route::get('/services', [SiteServiceController::class, 'index'])->name('site.services');
Route::get('/industries', [SiteIndustryController::class, 'index'])->name('site.industries');
Route::get('/process', [SiteProcessController::class, 'index'])->name('site.process');
Route::get('/faqs', [SiteFaqController::class, 'index'])->name('site.faqs');
Route::get('/companies', [SiteCompanyController::class, 'index'])->name('site.companies.index');
Route::get('/companies/{company}', [SiteCompanyController::class, 'show'])->name('site.companies.show');
Route::get('/products', [SiteProductController::class, 'categories'])->name('site.products.index');
Route::get('/products/{productCategory}', [SiteProductController::class, 'category'])->name('site.products.category');
Route::get('/products/{productCategory}/{product}', [SiteProductController::class, 'show'])->name('site.products.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');

    Route::get('/migrate', function () {
        Artisan::call('migrate', ['--force' => true]);

        return back()->with('status', 'Migrations run successfully.');
    })->name('migrate');

    Route::get('/seed', function () {
        Artisan::call('db:seed', ['--force' => true]);

        return back()->with('status', 'Database seeded successfully.');
    })->name('seed');

    Route::get('/clear', function () {
        Artisan::call('migrate:fresh', ['--force' => true]);

        return back()->with('status', 'Database refreshed successfully.');
    })->name('clear');

    Route::get('/link', function () {
        Artisan::call('storage:link');

        return back()->with('status', 'Storage linked successfully.');
    })->name('link');
});


Route::middleware('auth')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::post('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::post('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::post('/services/{service}/delete', [ServiceController::class, 'destroy'])->name('services.destroy');

    Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
    Route::get('/industries/create', [IndustryController::class, 'create'])->name('industries.create');
    Route::post('/industries', [IndustryController::class, 'store'])->name('industries.store');
    Route::get('/industries/{industry}/edit', [IndustryController::class, 'edit'])->name('industries.edit');
    Route::post('/industries/{industry}', [IndustryController::class, 'update'])->name('industries.update');
    Route::post('/industries/{industry}/delete', [IndustryController::class, 'destroy'])->name('industries.destroy');

    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::post('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::post('/companies/{company}/delete', [CompanyController::class, 'destroy'])->name('companies.destroy');

    Route::get('/factory-images', [FactoryImageController::class, 'index'])->name('factory-images.index');
    Route::get('/factory-images/create', [FactoryImageController::class, 'create'])->name('factory-images.create');
    Route::post('/factory-images', [FactoryImageController::class, 'store'])->name('factory-images.store');
    Route::get('/factory-images/{factoryImage}/edit', [FactoryImageController::class, 'edit'])->name('factory-images.edit');
    Route::post('/factory-images/{factoryImage}', [FactoryImageController::class, 'update'])->name('factory-images.update');
    Route::post('/factory-images/{factoryImage}/delete', [FactoryImageController::class, 'destroy'])->name('factory-images.destroy');

    Route::get('/product-categories', [ProductCategoryController::class, 'index'])->name('product-categories.index');
    Route::get('/product-categories/create', [ProductCategoryController::class, 'create'])->name('product-categories.create');
    Route::post('/product-categories', [ProductCategoryController::class, 'store'])->name('product-categories.store');
    Route::get('/product-categories/{productCategory}/edit', [ProductCategoryController::class, 'edit'])->name('product-categories.edit');
    Route::post('/product-categories/{productCategory}', [ProductCategoryController::class, 'update'])->name('product-categories.update');
    Route::post('/product-categories/{productCategory}/delete', [ProductCategoryController::class, 'destroy'])->name('product-categories.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/products/{product}/delete', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/processes', [ProcessController::class, 'index'])->name('processes.index');
    Route::get('/processes/create', [ProcessController::class, 'create'])->name('processes.create');
    Route::post('/processes', [ProcessController::class, 'store'])->name('processes.store');
    Route::get('/processes/{process}/edit', [ProcessController::class, 'edit'])->name('processes.edit');
    Route::post('/processes/{process}', [ProcessController::class, 'update'])->name('processes.update');
    Route::post('/processes/{process}/delete', [ProcessController::class, 'destroy'])->name('processes.destroy');

    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
    Route::post('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::post('/faqs/{faq}/delete', [FaqController::class, 'destroy'])->name('faqs.destroy');
});
