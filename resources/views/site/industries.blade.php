@extends('site.layouts.app')

@section('title', 'Industries')
@section('meta_description', 'We serve apparel, denim, home textile, footwear, PPE, and accessories industries with reliable, compliant sourcing.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'Industries We Serve',
        'eyebrowIcon' => 'bx bx-world',
        'title' => 'Supporting Businesses Across Global Markets',
        'subtitle' => 'We partner with businesses of all sizes, providing reliable sourcing solutions tailored to their unique product, quality, and supply chain requirements.',
        'trail' => ['Industries' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-4">
                @forelse ($industries as $index => $industry)
                    <div class="col-sm-6 col-lg-4">
                        <div class="bh-tile" data-bh-animate data-bh-delay="{{ ($index % 6) * 70 }}">
                            <span class="bh-icon-badge mb-3"><i class="{{ $industry->icon }}"></i></span>
                            <h5 class="text-white">{{ $industry->title }}</h5>
                            <p class="bh-text-muted mb-0">{{ $industry->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 bh-text-muted">No industries available yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
