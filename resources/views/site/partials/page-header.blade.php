@php
    $trail = $trail ?? [];
@endphp

<section class="bh-hero pb-0" style="padding-bottom: 3rem;">
    <div class="container bh-container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('site.home') }}"><i class="bx bx-home-alt"></i> Home</a></li>
                @foreach ($trail as $label => $url)
                    @if ($url)
                        <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>

        @isset($eyebrow)
            <span class="bh-eyebrow mb-3"><i class="{{ $eyebrowIcon ?? 'bx bx-info-circle' }}"></i> {{ $eyebrow }}</span>
        @endisset

        <h1 class="display-5 fw-bold text-white mb-3">{{ $title }}</h1>

        @isset($subtitle)
            <p class="fs-6 bh-text-muted mb-0" style="max-width: 640px;">{{ $subtitle }}</p>
        @endisset
    </div>
</section>
