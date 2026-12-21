@php
    $bhIndustryImages = ['woven-apparel', 'denim', 'home-textile', 'footwear-leather', 'ppe-nonwoven', 'bags-accessories'];
    $bhIndustryImage = $bhIndustryImages[($index ?? 0) % count($bhIndustryImages)];
@endphp

<div class="bh-tile bh-tile-media" data-bh-animate data-bh-delay="{{ ($index ?? 0) * 70 }}">
    <div class="bh-tile-img">
        <img src="{{ asset('site/images/industries/' . $bhIndustryImage . '.jpg') }}" alt="{{ $industry->title }}">
        <span class="bh-icon-badge bh-tile-icon"><i class="{{ $industry->icon }}"></i></span>
    </div>
    <div class="bh-tile-body">
        <h5 class="fw-bold">{{ $industry->title }}</h5>
        <p class="bh-text-muted mb-0">{{ ($compact ?? false) ? Str::limit($industry->description, 90) : $industry->description }}</p>
    </div>
</div>
