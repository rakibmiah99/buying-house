@extends('layouts.dashboard')

@section('title', 'Edit Company')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Companies /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('companies._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Company</button>
                    <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    @include('companies.partials.scripts')
@endsection
