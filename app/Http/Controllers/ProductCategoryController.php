<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $productCategories = ProductCategory::orderBy('position')->orderBy('id')->get();

        return view('product-categories.index', [
            'productCategories' => $productCategories,
        ]);
    }

    public function create(): View
    {
        return view('product-categories.create');
    }

    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        ProductCategory::create($request->validated());

        return redirect()->route('product-categories.index')->with('status', 'Product category created successfully.');
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('product-categories.edit', [
            'productCategory' => $productCategory,
        ]);
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->update($request->validated());

        return redirect()->route('product-categories.index')->with('status', 'Product category updated successfully.');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->delete();

        return redirect()->route('product-categories.index')->with('status', 'Product category deleted successfully.');
    }
}
