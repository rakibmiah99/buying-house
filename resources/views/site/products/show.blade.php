@extends('site.layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit(strip_tags($product->description), 150))

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => $category->name,
        'eyebrowIcon' => 'bx bx-category',
        'title' => $product->name,
        'trail' => [
            'Products' => route('site.products.index'),
            $category->name => route('site.products.category', $category),
            $product->name => null,
        ],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-5">
                <div class="col-lg-6">
                    @php
                        $bhMainImage = $product->images->firstWhere('is_thumbnail', true) ?? $product->images->first();
                    @endphp

                    <div class="bh-gallery-item mb-3" style="aspect-ratio: 1/1;">
                        @if ($bhMainImage)
                            <img id="bhMainProductImage" src="{{ asset('storage/' . $bhMainImage->image) }}" alt="{{ $product->name }}">
                        @else
                            @include('site.partials.fabric-image', ['name' => $category->name])
                        @endif
                    </div>

                    @if ($product->images->count() > 1)
                        <div class="row g-2 bh-thumb-strip">
                            @foreach ($product->images as $image)
                                <div class="col-3">
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $product->name }}" class="{{ $bhMainImage && $image->id === $bhMainImage->id ? 'is-active' : '' }}" data-bh-full="{{ asset('storage/' . $image->image) }}">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    <span class="bh-badge-soft mb-3 d-inline-block">{{ $category->name }}</span>
                    <h2 class="fw-bold mb-4">{{ $product->name }}</h2>
                    <div class="bh-rich-text bh-text-muted">
                        {!! $product->description !!}
                    </div>

                    <a href="{{ route('site.home') }}#bhContact" class="btn btn-bh-accent mt-4">Request a Quote <i class="bx bx-right-arrow-alt ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var mainImage = document.getElementById('bhMainProductImage');
            if (! mainImage) {
                return;
            }

            document.querySelectorAll('.bh-thumb-strip img').forEach(function (thumb) {
                thumb.addEventListener('click', function () {
                    mainImage.src = thumb.getAttribute('data-bh-full');
                    document.querySelectorAll('.bh-thumb-strip img').forEach(function (el) {
                        el.classList.remove('is-active');
                    });
                    thumb.classList.add('is-active');
                });
            });
        });
    </script>
@endpush
