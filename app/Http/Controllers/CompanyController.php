<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::latest()->get();

        return view('companies.index', [
            'companies' => $companies,
        ]);
    }

    public function create(): View
    {
        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['product_and_services'] = array_values(array_filter($data['product_and_services'] ?? []));

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('companies', 'public');
        }

        Company::create($data);

        return redirect()->route('companies.index')->with('status', 'Company created successfully.');
    }

    public function edit(Company $company): View
    {
        return view('companies.edit', [
            'company' => $company,
        ]);
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $data = $request->validated();
        $data['product_and_services'] = array_values(array_filter($data['product_and_services'] ?? []));
        unset($data['remove_banner']);

        if ($request->hasFile('banner')) {
            if ($company->banner) {
                Storage::disk('public')->delete($company->banner);
            }

            $data['banner'] = $request->file('banner')->store('companies', 'public');
        } elseif ($request->boolean('remove_banner')) {
            if ($company->banner) {
                Storage::disk('public')->delete($company->banner);
            }

            $data['banner'] = null;
        }

        $company->update($data);

        return redirect()->route('companies.index')->with('status', 'Company updated successfully.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        if ($company->banner) {
            Storage::disk('public')->delete($company->banner);
        }

        $company->delete();

        return redirect()->route('companies.index')->with('status', 'Company deleted successfully.');
    }
}
