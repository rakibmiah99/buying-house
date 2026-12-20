@extends('layouts.dashboard')

@section('title', 'Create Process')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Processes /</span> Create
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('processes.store') }}" method="POST">
                @csrf

                @include('processes._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Process</button>
                    <a href="{{ route('processes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    @include('processes.partials.scripts')
@endsection
