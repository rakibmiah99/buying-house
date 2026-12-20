@extends('layouts.dashboard')

@section('title', 'Services')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> Services
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Services</h5>

            <a href="{{ route('services.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create Service
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td style="width: 60px;">
                                <div class="rounded bg-label-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="{{ $service->icon }} bx-sm"></i>
                                </div>
                            </td>
                            <td>{{ $service->title }}</td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($service->description, 80) }}</td>
                            <td class="text-end">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No services found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
