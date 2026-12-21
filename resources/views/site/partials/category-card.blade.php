@php
    $bhThumb = optional($category->products->first())->thumbnail;
@endphp

<a href="{{ route('site.products.category', $category) }}" class="bh-card bh-product-card d-block overflow-hidden text-decoration-none">
    <div class="bh-product-img">
        @if ($bhThumb)
            <img src="{{ asset('storage/' . $bhThumb->image) }}" alt="{{ $category->name }}">
        @else
            @include('site.partials.fabric-image', ['name' => $category->name])
        @endif
    </div>
    <div class="p-4">
        <span class="bh-icon-badge mb-3"><i class="bx bx-category"></i></span>
        <h5 class="fw-bold mb-1">{{ $category->name }}</h5>
        <div class="bh-badge-soft d-inline-block mb-2">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</div>
        <div class="bh-accent fw-semibold small">Explore {{ $category->name }} <i class="bx bx-right-arrow-alt"></i></div>
    </div>
</a>
