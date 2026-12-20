@extends('layouts.dashboard')

@section('title', 'Edit Industry')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Industries /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('industries.update', $industry) }}" method="POST">
                @csrf

                @include('industries._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Industry</button>
                    <a href="{{ route('industries.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    @include('industries.partials.scripts')
@endsection
