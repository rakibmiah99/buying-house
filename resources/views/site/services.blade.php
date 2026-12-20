@extends('site.layouts.app')

@section('title', 'Services')
@section('meta_description', 'Comprehensive sourcing services including vendor selection, sample development, quality inspection, compliance audits, and logistics.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'What We Do',
        'eyebrowIcon' => 'bx bx-briefcase',
        'title' => 'Our Services',
        'subtitle' => 'Comprehensive sourcing solutions tailored to meet the unique needs of our global clients.',
        'trail' => ['Services' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-4">
                @forelse ($services as $index => $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="bh-tile" data-bh-animate data-bh-delay="{{ ($index % 6) * 80 }}">
                            <span class="bh-icon-badge mb-3"><i class="{{ $service->icon }}"></i></span>
                            <h5 class="text-white">{{ $service->title }}</h5>
                            <p class="bh-text-muted mb-0">{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 bh-text-muted">No services available yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
