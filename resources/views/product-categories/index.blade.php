@extends('layouts.dashboard')

@section('title', 'Product Categories')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> Product Categories
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Product Categories</h5>

            <a href="{{ route('product-categories.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create Category
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productCategories as $productCategory)
                        <tr>
                            <td>{{ $productCategory->name }}</td>
                            <td><span class="badge bg-label-secondary">{{ $productCategory->position ?? '—' }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('product-categories.edit', $productCategory) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('product-categories.destroy', $productCategory) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No product categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
