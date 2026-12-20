@extends('layouts.dashboard')

@section('title', 'Factory Images')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> Factory Images
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Factory Images</h5>

            <a href="{{ route('factory-images.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Add Image
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($factoryImages as $factoryImage)
                        <tr>
                            <td style="width: 80px;">
                                <img src="{{ asset('storage/' . $factoryImage->image) }}" alt="" class="rounded" style="width: 56px; height: 56px; object-fit: cover;" />
                            </td>
                            <td>{{ $factoryImage->name ?? '—' }}</td>
                            <td><span class="badge bg-label-secondary">{{ $factoryImage->position ?? '—' }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('factory-images.edit', $factoryImage) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('factory-images.destroy', $factoryImage) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No factory images found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
