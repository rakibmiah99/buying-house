@extends('layouts.dashboard')

@section('title', 'Products')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> Products
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Products</h5>

            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create Product
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Images</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td style="width: 80px;">
                                @php $thumbnail = $product->images->firstWhere('is_thumbnail', true) ?? $product->images->first(); @endphp
                                @if ($thumbnail)
                                    <img src="{{ asset('storage/' . $thumbnail->image) }}" alt="" class="rounded" style="width: 56px; height: 56px; object-fit: cover;" />
                                @else
                                    <div class="rounded bg-label-secondary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                        <i class="bx bx-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td class="text-muted">{{ $product->category->name ?? '—' }}</td>
                            <td><span class="badge bg-label-primary">{{ $product->images->count() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
