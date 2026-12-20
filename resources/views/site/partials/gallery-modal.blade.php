@php
    $modalId = $modalId ?? 'bhGalleryModal';
    $carouselId = $modalId . 'Carousel';
    $counterId = $modalId . 'Counter';
@endphp

<div class="modal fade bh-gallery-modal" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <button type="button" class="btn-close btn-close-white bh-gallery-close" data-bs-dismiss="modal" aria-label="Close"></button>

            <div id="{{ $carouselId }}" class="carousel slide bh-gallery-carousel" data-bs-ride="false">
                <div class="bh-gallery-counter" id="{{ $counterId }}">1 / {{ $images->count() }}</div>

                <div class="carousel-inner">
                    @foreach ($images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->name }}">
                            @if ($image->name)
                                <div class="carousel-caption">
                                    <p class="mb-0">{{ $image->name }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</div>
