@extends('layouts.dashboard')

@section('title', 'Edit Service')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Services /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf

                @include('services._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Service</button>
                    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    @include('services.partials.scripts')
@endsection
