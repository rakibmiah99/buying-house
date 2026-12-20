<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcessRequest;
use App\Http\Requests\UpdateProcessRequest;
use App\Models\Process;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function index(): View
    {
        $processes = Process::orderBy('position')->orderBy('id')->get();

        return view('processes.index', [
            'processes' => $processes,
        ]);
    }

    public function create(): View
    {
        return view('processes.create');
    }

    public function store(StoreProcessRequest $request): RedirectResponse
    {
        Process::create($request->validated());

        return redirect()->route('processes.index')->with('status', 'Process created successfully.');
    }

    public function edit(Process $process): View
    {
        return view('processes.edit', [
            'process' => $process,
        ]);
    }

    public function update(UpdateProcessRequest $request, Process $process): RedirectResponse
    {
        $process->update($request->validated());

        return redirect()->route('processes.index')->with('status', 'Process updated successfully.');
    }

    public function destroy(Process $process): RedirectResponse
    {
        $process->delete();

        return redirect()->route('processes.index')->with('status', 'Process deleted successfully.');
    }
}
