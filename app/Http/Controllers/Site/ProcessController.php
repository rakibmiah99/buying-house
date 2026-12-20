<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Process;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function index(): View
    {
        return view('site.process', [
            'processes' => Process::orderBy('position')->orderBy('id')->get(),
        ]);
    }
}
