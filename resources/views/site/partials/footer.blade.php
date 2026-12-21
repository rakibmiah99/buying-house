@php
    $bhFooterCompany = \App\Models\Company::query()->oldest('id')->first();
@endphp

<section id="bhContact" class="bh-section pb-0">
    <div class="container bh-container">
        <div class="bh-card p-4 p-md-5" style="background: linear-gradient(135deg, var(--bh-accent-soft), transparent);">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="bh-eyebrow mb-3 d-inline-flex"><i class="bx bx-envelope-open"></i> Get In Touch</span>
                    <h2 class="h3 fw-bold mb-2">Have a sourcing requirement? Let&rsquo;s talk.</h2>
                    <p class="bh-text-muted mb-0">Share your product, quantity, and target price &mdash; our merchandising team will get back to you with a tailored sourcing plan.</p>
                </div>
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3">
                        @if ($bhFooterCompany?->email)
                            <a href="mailto:{{ $bhFooterCompany->email }}" class="d-flex align-items-center gap-3 text-decoration-none">
                                <span class="bh-icon-badge"><i class="bx bx-envelope"></i></span>
                                <span class="fw-semibold" style="color: var(--bh-text);">{{ $bhFooterCompany->email }}</span>
                            </a>
                        @endif
                        @if ($bhFooterCompany?->contact)
                            <a href="tel:{{ $bhFooterCompany->contact }}" class="d-flex align-items-center gap-3 text-decoration-none">
                                <span class="bh-icon-badge"><i class="bx bx-phone"></i></span>
                                <span class="fw-semibold" style="color: var(--bh-text);">{{ $bhFooterCompany->contact }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bh-footer mt-5">
    <div class="container bh-container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a class="bh-brand navbar-brand mb-3 d-inline-flex" href="{{ route('site.home') }}">
                    <span class="bh-brand-mark"><img src="{{ asset('site/images/logo.png') }}" alt="{{ config('app.name') }} logo"></span>
                    <span>{{ config('app.name') }}</span>
                </a>
                <p class="bh-text-muted">
                    {{ $bhFooterCompany->description ?? 'A trusted buying house connecting global brands with quality, compliant manufacturing partners across Bangladesh.' }}
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="mb-3">Explore</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ route('site.services') }}">Services</a></li>
                    <li><a href="{{ route('site.industries') }}">Industries</a></li>
                    <li><a href="{{ route('site.process') }}">Our Process</a></li>
                    <li><a href="{{ route('site.products.index') }}">Products</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="mb-3">Company</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ route('site.companies.index') }}">Our Companies</a></li>
                    <li><a href="{{ route('site.faqs') }}">FAQs</a></li>
                    <li><a href="{{ route('site.home') }}#bhContact">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h6 class="mb-3">Head Office</h6>
                @if ($bhFooterCompany?->address)
                    <p class="bh-text-muted d-flex gap-2 mb-2">
                        <i class="bx bx-map text-bh-accent bh-accent"></i>
                        <span>{{ $bhFooterCompany->address }}</span>
                    </p>
                @endif
            </div>
        </div>

        <hr class="bh-divider my-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small bh-text-muted">
            <span>&copy; {{ \Illuminate\Support\Carbon::now()->year }} {{ config('app.name') }}. All rights reserved.</span>
            <span>Sourcing with integrity, delivering with precision.</span>
        </div>
    </div>
</footer>
