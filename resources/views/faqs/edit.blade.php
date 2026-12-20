@extends('layouts.dashboard')

@section('title', 'Edit FAQ')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/summernote/summernote-bs5.min.css') }}" />
@endsection

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">FAQs /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('faqs.update', $faq) }}" method="POST">
                @csrf

                @include('faqs._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update FAQ</button>
                    <a href="{{ route('faqs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/vendor/libs/summernote/summernote-bs5.min.js') }}"></script>
    @include('faqs.partials.scripts')
@endsection
