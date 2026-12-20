<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('site.faqs', [
            'faqs' => Faq::orderBy('position')->orderBy('id')->get(),
        ]);
    }
}
