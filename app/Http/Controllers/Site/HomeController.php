<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\FactoryImage;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Process;
use App\Models\ProductCategory;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('site.home', [
            'services' => Service::latest()->take(6)->get(),
            'industries' => Industry::latest()->take(8)->get(),
            'processes' => Process::orderBy('position')->orderBy('id')->get(),
            'categories' => ProductCategory::withCount('products')->with('products.thumbnail')->orderBy('position')->orderBy('id')->take(4)->get(),
            'factoryImages' => FactoryImage::orderBy('position')->orderBy('id')->take(6)->get(),
            'companies' => Company::latest()->take(3)->get(),
            'faqs' => Faq::orderBy('position')->orderBy('id')->take(6)->get(),
        ]);
    }
}
