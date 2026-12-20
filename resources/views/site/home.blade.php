@extends('site.layouts.app')

@section('title', 'Home')
@section('meta_description', 'A trusted buying house connecting global brands with quality, compliant manufacturing partners across Bangladesh.')

@section('content')

    {{-- Hero --}}
    <section class="bh-hero">
        <div class="container bh-container position-relative">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9">
                    <span class="bh-eyebrow mb-4 animate__animated animate__fadeInDown"><i class="bx bx-globe"></i> Global Sourcing Partner</span>
                    <h1 class="display-3 mb-4 animate__animated animate__fadeInUp">
                        Sourcing Quality Products, <span class="bh-accent bh-serif fst-italic">Delivered</span> With Precision
                    </h1>
                    <p class="fs-5 bh-text-muted mb-5 mx-auto animate__animated animate__fadeInUp" style="max-width: 640px;" data-bh-animate data-bh-delay="150">
                        We connect global brands with reliable, compliant factories across Bangladesh &mdash; managing sourcing, quality, and logistics from concept to delivery.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center animate__animated animate__fadeInUp" data-bh-animate data-bh-delay="250">
                        <a href="{{ route('site.products.index') }}" class="btn btn-bh-accent">Explore Our Products <i class="bx bx-right-arrow-alt ms-1"></i></a>
                        <a href="#bhContact" class="btn btn-bh-outline">Talk To Us</a>
                    </div>
                </div>
            </div>

            <div class="row mt-5 pt-4 text-center g-3">
                <div class="col-6 col-lg-3 bh-stat" data-bh-animate>
                    <div class="num">{{ $industries->count() }}+</div>
                    <div class="bh-text-muted small text-uppercase">Industries Served</div>
                </div>
                <div class="col-6 col-lg-3 bh-stat" data-bh-animate data-bh-delay="100">
                    <div class="num">{{ $services->count() }}+</div>
                    <div class="bh-text-muted small text-uppercase">Core Services</div>
                </div>
                <div class="col-6 col-lg-3 bh-stat" data-bh-animate data-bh-delay="200">
                    <div class="num">{{ $categories->sum('products_count') }}+</div>
                    <div class="bh-text-muted small text-uppercase">Products Sourced</div>
                </div>
                <div class="col-6 col-lg-3" data-bh-animate data-bh-delay="300">
                    <div class="num">{{ $companies->count() }}+</div>
                    <div class="bh-text-muted small text-uppercase">Partner Companies</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="bh-section">
        <div class="container bh-container">
            <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                <span class="bh-eyebrow mb-3"><i class="bx bx-briefcase"></i> What We Do</span>
                <h2 class="h1">Our <span class="bh-accent">Services</span></h2>
                <p class="bh-text-muted">We provide comprehensive sourcing solutions tailored to meet the unique needs of our global clients.</p>
            </div>

            <div class="row g-4">
                @foreach ($services as $index => $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="bh-tile" data-bh-animate data-bh-delay="{{ $index * 80 }}">
                            <span class="bh-icon-badge mb-3"><i class="{{ $service->icon }}"></i></span>
                            <h5 class="text-white">{{ $service->title }}</h5>
                            <p class="bh-text-muted mb-0">{{ Str::limit($service->description, 110) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('site.services') }}" class="btn btn-bh-outline">View All Services <i class="bx bx-right-arrow-alt ms-1"></i></a>
            </div>
        </div>
    </section>

    {{-- Industries --}}
    <section class="bh-section bh-bg-soft" style="background: var(--bh-bg-soft); border-block: 1px solid var(--bh-border);">
        <div class="container bh-container">
            <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                <span class="bh-eyebrow mb-3"><i class="bx bx-world"></i> Industries We Serve</span>
                <h2 class="h1">Supporting Businesses Across <span class="bh-accent">Global Markets</span></h2>
                <p class="bh-text-muted">We partner with businesses of all sizes, providing reliable sourcing solutions tailored to their unique product, quality, and supply chain requirements.</p>
            </div>

            <div class="row g-4">
                @foreach ($industries as $index => $industry)
                    <div class="col-sm-6 col-lg-3">
                        <div class="bh-tile" data-bh-animate data-bh-delay="{{ $index * 70 }}">
                            <span class="bh-icon-badge mb-3"><i class="{{ $industry->icon }}"></i></span>
                            <h6 class="text-white">{{ $industry->title }}</h6>
                            <p class="bh-text-muted small mb-0">{{ Str::limit($industry->description, 90) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('site.industries') }}" class="btn btn-bh-outline">View All Industries <i class="bx bx-right-arrow-alt ms-1"></i></a>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="bh-section">
        <div class="container bh-container">
            <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                <span class="bh-eyebrow mb-3"><i class="bx bx-git-repo-forked"></i> Our Process</span>
                <h2 class="h1">How We <span class="bh-accent">Source</span> For You</h2>
                <p class="bh-text-muted">A structured approach from understanding your requirements to delivering quality products on time.</p>
            </div>

            <div class="bh-timeline mx-auto" style="max-width: 980px;">
                @foreach ($processes as $index => $process)
                    <div class="bh-timeline-item" data-bh-animate data-bh-delay="{{ $index * 90 }}">
                        <span class="bh-timeline-node"><i class="{{ $process->icon }}"></i></span>
                        <div class="bh-timeline-card">
                            <h5 class="text-white mb-2">{{ $process->title }}</h5>
                            <p class="bh-text-muted mb-0">{{ $process->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Products & Categories --}}
    @if ($categories->isNotEmpty())
        <section class="bh-section" style="background: var(--bh-bg-soft); border-block: 1px solid var(--bh-border);">
            <div class="container bh-container">
                <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                    <span class="bh-eyebrow mb-3"><i class="bx bx-package"></i> What We Offer</span>
                    <h2 class="h1">Products &amp; <span class="bh-accent">Categories</span></h2>
                    <p class="bh-text-muted">We source a wide range of products across multiple categories to meet diverse market demands.</p>
                </div>

                <div class="row g-4">
                    @foreach ($categories as $index => $category)
                        <div class="col-sm-6 col-lg-3" data-bh-animate data-bh-delay="{{ $index * 90 }}">
                            @include('site.partials.category-card', ['category' => $category])
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('site.products.index') }}" class="btn btn-bh-accent">View All Categories <i class="bx bx-right-arrow-alt ms-1"></i></a>
                </div>
            </div>
        </section>
    @endif

    {{-- Factory gallery --}}
    @if ($factoryImages->isNotEmpty())
        <section class="bh-section">
            <div class="container bh-container">
                <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                    <span class="bh-eyebrow mb-3"><i class="bx bx-images"></i> Inside Our Network</span>
                    <h2 class="h1">A Look Into Our <span class="bh-accent">Facilities</span></h2>
                    <p class="bh-text-muted">Snapshots from the production floors we work with every day.</p>
                </div>

                <div class="row g-3">
                    @foreach ($factoryImages as $index => $image)
                        <div class="col-6 col-lg-4" data-bh-animate data-bh-delay="{{ $index * 70 }}">
                            <button type="button" class="bh-gallery-item" style="aspect-ratio: 4/3;" data-bs-toggle="modal" data-bs-target="#bhGalleryModal" data-bh-slide-to="{{ $index }}">
                                <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->name }}">
                                <span class="bh-gallery-zoom"><i class="bx bx-expand"></i></span>
                                @if ($image->name)
                                    <div class="bh-gallery-caption text-white">{{ $image->name }}</div>
                                @endif
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('site.partials.gallery-modal', ['images' => $factoryImages, 'modalId' => 'bhGalleryModal'])
    @endif

    {{-- Companies --}}
    @if ($companies->isNotEmpty())
        <section class="bh-section" style="background: var(--bh-bg-soft); border-block: 1px solid var(--bh-border);">
            <div class="container bh-container">
                <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                    <span class="bh-eyebrow mb-3"><i class="bx bx-buildings"></i> Our Network</span>
                    <h2 class="h1">Companies We <span class="bh-accent">Work With</span></h2>
                    <p class="bh-text-muted">A glimpse of the manufacturing partners behind every order we deliver.</p>
                </div>

                <div class="row g-4">
                    @foreach ($companies as $index => $company)
                        <div class="col-lg-4" data-bh-animate data-bh-delay="{{ $index * 100 }}">
                            <a href="{{ route('site.companies.show', $company) }}" class="bh-card d-block overflow-hidden text-decoration-none h-100">
                                <div class="bh-product-img bh-product-card" style="aspect-ratio: 16/7;">
                                    @if ($company->banner)
                                        <img src="{{ asset('storage/' . $company->banner) }}" alt="{{ $company->name }}" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: var(--bh-accent-soft);">
                                            <i class="bx bx-buildings fs-1 bh-accent"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h5 class="text-white mb-2">{{ $company->name }}</h5>
                                    <p class="bh-text-muted small mb-0">{{ Str::limit($company->description, 100) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('site.companies.index') }}" class="btn btn-bh-outline">View All Companies <i class="bx bx-right-arrow-alt ms-1"></i></a>
                </div>
            </div>
        </section>
    @endif

    {{-- FAQs --}}
    @if ($faqs->isNotEmpty())
        <section class="bh-section">
            <div class="container bh-container">
                <div class="bh-section-head text-center mx-auto mb-5" data-bh-animate>
                    <span class="bh-eyebrow mb-3"><i class="bx bx-help-circle"></i> FAQs</span>
                    <h2 class="h1">Frequently Asked <span class="bh-accent">Questions</span></h2>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="accordion bh-accordion" id="bhFaqAccordion">
                            @foreach ($faqs as $index => $faq)
                                <div class="accordion-item" data-bh-animate data-bh-delay="{{ $index * 60 }}">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#bhFaq{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="bhFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#bhFaqAccordion">
                                        <div class="accordion-body bh-rich-text">
                                            {!! $faq->answer !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('site.faqs') }}" class="btn btn-bh-outline">View All FAQs <i class="bx bx-right-arrow-alt ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection
