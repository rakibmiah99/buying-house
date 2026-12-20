<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIndustryRequest;
use App\Http\Requests\UpdateIndustryRequest;
use App\Models\Industry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndustryController extends Controller
{
    public function index(): View
    {
        $industries = Industry::latest()->get();

        return view('industries.index', [
            'industries' => $industries,
        ]);
    }

    public function create(): View
    {
        return view('industries.create');
    }

    public function store(StoreIndustryRequest $request): RedirectResponse
    {
        Industry::create($request->validated());

        return redirect()->route('industries.index')->with('status', 'Industry created successfully.');
    }

    public function edit(Industry $industry): View
    {
        return view('industries.edit', [
            'industry' => $industry,
        ]);
    }

    public function update(UpdateIndustryRequest $request, Industry $industry): RedirectResponse
    {
        $industry->update($request->validated());

        return redirect()->route('industries.index')->with('status', 'Industry updated successfully.');
    }

    public function destroy(Industry $industry): RedirectResponse
    {
        $industry->delete();

        return redirect()->route('industries.index')->with('status', 'Industry deleted successfully.');
    }
}
