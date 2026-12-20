@extends('layouts.dashboard')

@section('title', 'Edit Factory Image')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Factory Images /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('factory-images.update', $factoryImage) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('factory-images._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('factory-images.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    @include('factory-images.partials.scripts')
@endsection
