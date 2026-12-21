@extends('site.layouts.app')

@section('title', $company->name)
@section('meta_description', Str::limit($company->description, 150))

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'Company Profile',
        'eyebrowIcon' => 'bx bx-buildings',
        'title' => $company->name,
        'trail' => ['Companies' => route('site.companies.index'), $company->name => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if ($company->banner)
                        <div class="bh-gallery-item mb-4" style="aspect-ratio: 16/8;">
                            <img src="{{ asset('storage/' . $company->banner) }}" alt="{{ $company->name }}">
                        </div>
                    @endif

                    <h3 class="fw-bold mb-3">About {{ $company->name }}</h3>
                    <div class="bh-rich-text bh-text-muted mb-4">
                        <p>{{ $company->about }}</p>
                    </div>

                    @if (! empty($company->product_and_services))
                        <h5 class="fw-bold mb-3">Products &amp; Services</h5>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($company->product_and_services as $item)
                                <span class="bh-badge-soft"><i class="bx bx-check bh-accent"></i> {{ $item }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="bh-card p-4">
                        <h6 class="fw-bold mb-3">Contact Information</h6>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            <li class="d-flex gap-3">
                                <span class="bh-icon-badge"><i class="bx bx-map"></i></span>
                                <span class="bh-text-muted">{{ $company->address }}</span>
                            </li>
                            <li class="d-flex gap-3 align-items-center">
                                <span class="bh-icon-badge"><i class="bx bx-phone"></i></span>
                                <a href="tel:{{ $company->contact }}" class="fw-semibold" style="color: var(--bh-text);">{{ $company->contact }}</a>
                            </li>
                            <li class="d-flex gap-3 align-items-center">
                                <span class="bh-icon-badge"><i class="bx bx-envelope"></i></span>
                                <a href="mailto:{{ $company->email }}" class="fw-semibold" style="color: var(--bh-text);">{{ $company->email }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
