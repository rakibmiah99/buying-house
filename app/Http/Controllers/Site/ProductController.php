<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function categories(): View
    {
        return view('site.products.categories', [
            'categories' => ProductCategory::withCount('products')->with('products.thumbnail')->orderBy('position')->orderBy('id')->get(),
        ]);
    }

    public function category(ProductCategory $productCategory): View
    {
        return view('site.products.category', [
            'category' => $productCategory,
            'categories' => ProductCategory::withCount('products')->orderBy('position')->orderBy('id')->get(),
            'products' => $productCategory->products()->with('thumbnail')->latest()->get(),
        ]);
    }

    public function show(ProductCategory $productCategory, Product $product): View
    {
        if ($product->product_category_id !== $productCategory->id) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $product->load('images');

        return view('site.products.show', [
            'category' => $productCategory,
            'product' => $product,
        ]);
    }
}
