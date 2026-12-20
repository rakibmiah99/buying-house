<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'images'])->latest()->get();

        return view('products.index', [
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => ProductCategory::orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $images = $data['images'] ?? [];
        $thumbnailSelector = $data['thumbnail'] ?? null;
        unset($data['images'], $data['thumbnail']);

        $product = Product::create($data);

        $newImageIds = [];
        foreach ($images as $image) {
            $created = $product->images()->create([
                'image' => $image->store('products', 'public'),
            ]);
            $newImageIds[] = $created->id;
        }

        $this->applyThumbnailSelection($product, $thumbnailSelector, [], $newImageIds);

        return redirect()->route('products.index')->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('products.edit', [
            'product' => $product,
            'categories' => ProductCategory::orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $images = $data['images'] ?? [];
        $removeImageIds = $data['remove_images'] ?? [];
        $thumbnailSelector = $data['thumbnail'] ?? null;
        unset($data['images'], $data['remove_images'], $data['thumbnail']);

        $product->update($data);

        if (! empty($removeImageIds)) {
            $toRemove = $product->images()->whereIn('id', $removeImageIds)->get();

            foreach ($toRemove as $image) {
                Storage::disk('public')->delete($image->image);
                $image->delete();
            }
        }

        $existingImageIds = $product->images()->pluck('id')->all();

        $newImageIds = [];
        foreach ($images as $image) {
            $created = $product->images()->create([
                'image' => $image->store('products', 'public'),
            ]);
            $newImageIds[] = $created->id;
        }

        $this->applyThumbnailSelection($product, $thumbnailSelector, $existingImageIds, $newImageIds);

        return redirect()->route('products.index')->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('status', 'Product deleted successfully.');
    }

    /**
     * Resolve which image should be the product's thumbnail and persist it,
     * guaranteeing at most one image per product is ever marked as the thumbnail.
     *
     * @param  array<int>  $existingImageIds  IDs of images that still belong to the product (after any removals).
     * @param  array<int>  $newImageIds  IDs of images just created, in upload order.
     */
    private function applyThumbnailSelection(Product $product, ?string $selector, array $existingImageIds, array $newImageIds): void
    {
        $thumbnailId = null;

        if ($selector && str_starts_with($selector, 'existing_')) {
            $id = (int) substr($selector, 9);

            if (in_array($id, $existingImageIds, true)) {
                $thumbnailId = $id;
            }
        } elseif ($selector && str_starts_with($selector, 'new_')) {
            $index = (int) substr($selector, 4);
            $thumbnailId = $newImageIds[$index] ?? null;
        }

        if (! $thumbnailId) {
            $thumbnailId = $product->images()->orderBy('id')->value('id');
        }

        $product->images()->update(['is_thumbnail' => false]);

        if ($thumbnailId) {
            $product->images()->whereKey($thumbnailId)->update(['is_thumbnail' => true]);
        }
    }
}
