@extends('site.layouts.app')

@section('title', $category->name)
@section('meta_description', 'Browse ' . $category->name . ' products sourced through our verified manufacturing partners.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'Product Category',
        'eyebrowIcon' => 'bx bx-category',
        'title' => $category->name,
        'trail' => ['Products' => route('site.products.index'), $category->name => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-2 mb-5">
                <div class="col-12 d-flex flex-wrap gap-2">
                    @foreach ($categories as $cat)
                        <a href="{{ route('site.products.category', $cat) }}" class="btn btn-sm {{ $cat->id === $category->id ? 'btn-bh-accent' : 'btn-bh-outline' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse ($products as $index => $product)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('site.products.show', [$category, $product]) }}" class="bh-card bh-product-card d-block overflow-hidden text-decoration-none" data-bh-animate data-bh-delay="{{ ($index % 6) * 90 }}">
                            <div class="bh-product-img">
                                @if ($product->thumbnail)
                                    <img src="{{ asset('storage/' . $product->thumbnail->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: var(--bh-accent-soft);">
                                        <i class="bx bx-image-alt fs-1 bh-accent"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h5 class="text-white mb-1">{{ $product->name }}</h5>
                                <p class="bh-text-muted small mb-0">{{ Str::limit(strip_tags($product->description), 90) }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 bh-text-muted">No products in this category yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
