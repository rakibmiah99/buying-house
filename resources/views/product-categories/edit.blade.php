@extends('layouts.dashboard')

@section('title', 'Edit Product Category')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Product Categories /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('product-categories.update', $productCategory) }}" method="POST">
                @csrf

                @include('product-categories._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
