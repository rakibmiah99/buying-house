<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('site.companies.index', [
            'companies' => Company::latest()->get(),
        ]);
    }

    public function show(Company $company): View
    {
        return view('site.companies.show', [
            'company' => $company,
        ]);
    }
}
