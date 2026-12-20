<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\View\View;

class IndustryController extends Controller
{
    public function index(): View
    {
        return view('site.industries', [
            'industries' => Industry::latest()->get(),
        ]);
    }
}
