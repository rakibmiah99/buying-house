<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFactoryImageRequest;
use App\Http\Requests\UpdateFactoryImageRequest;
use App\Models\FactoryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FactoryImageController extends Controller
{
    public function index(): View
    {
        $factoryImages = FactoryImage::orderBy('position')->orderBy('id')->get();

        return view('factory-images.index', [
            'factoryImages' => $factoryImages,
        ]);
    }

    public function create(): View
    {
        return view('factory-images.create');
    }

    public function store(StoreFactoryImageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->file('image')->store('factory-images', 'public');

        FactoryImage::create($data);

        return redirect()->route('factory-images.index')->with('status', 'Factory image created successfully.');
    }

    public function edit(FactoryImage $factoryImage): View
    {
        return view('factory-images.edit', [
            'factoryImage' => $factoryImage,
        ]);
    }

    public function update(UpdateFactoryImageRequest $request, FactoryImage $factoryImage): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($factoryImage->image);
            $data['image'] = $request->file('image')->store('factory-images', 'public');
        }

        $factoryImage->update($data);

        return redirect()->route('factory-images.index')->with('status', 'Factory image updated successfully.');
    }

    public function destroy(FactoryImage $factoryImage): RedirectResponse
    {
        Storage::disk('public')->delete($factoryImage->image);
        $factoryImage->delete();

        return redirect()->route('factory-images.index')->with('status', 'Factory image deleted successfully.');
    }
}
