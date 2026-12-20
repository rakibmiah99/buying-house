@extends('site.layouts.app')

@section('title', 'Products & Categories')
@section('meta_description', 'We source a wide range of products across multiple categories to meet diverse market demands.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'What We Offer',
        'eyebrowIcon' => 'bx bx-package',
        'title' => 'Products & Categories',
        'subtitle' => 'We source a wide range of products across multiple categories to meet diverse market demands.',
        'trail' => ['Products' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-4">
                @forelse ($categories as $index => $category)
                    <div class="col-sm-6 col-lg-3" data-bh-animate data-bh-delay="{{ ($index % 8) * 80 }}">
                        @include('site.partials.category-card', ['category' => $category])
                    </div>
                @empty
                    <div class="col-12 text-center py-5 bh-text-muted">No product categories available yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
