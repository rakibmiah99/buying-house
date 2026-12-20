@extends('site.layouts.app')

@section('title', 'Companies')
@section('meta_description', 'Meet the manufacturing partners and companies behind every order we deliver.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'Our Network',
        'eyebrowIcon' => 'bx bx-buildings',
        'title' => 'Companies We Work With',
        'subtitle' => 'A glimpse of the manufacturing partners behind every order we deliver.',
        'trail' => ['Companies' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row g-4">
                @forelse ($companies as $index => $company)
                    <div class="col-lg-4">
                        <a href="{{ route('site.companies.show', $company) }}" class="bh-card d-block overflow-hidden text-decoration-none h-100" data-bh-animate data-bh-delay="{{ ($index % 6) * 90 }}">
                            <div class="bh-product-img bh-product-card" style="aspect-ratio: 16/9;">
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
                                <p class="bh-text-muted small mb-3">{{ Str::limit($company->description, 110) }}</p>
                                @if (! empty($company->product_and_services))
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach (array_slice($company->product_and_services, 0, 3) as $item)
                                            <span class="bh-badge-soft">{{ $item }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 bh-text-muted">No companies available yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
