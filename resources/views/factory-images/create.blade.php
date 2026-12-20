@extends('layouts.dashboard')

@section('title', 'Add Factory Image')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Factory Images /</span> Create
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('factory-images.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('factory-images._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('factory-images.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    @include('factory-images.partials.scripts')
@endsection
