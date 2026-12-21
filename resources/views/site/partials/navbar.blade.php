<nav class="navbar navbar-expand-lg bh-navbar" id="bhNavbar">
    <div class="container bh-container py-2">
        <a class="bh-brand navbar-brand" href="{{ route('site.home') }}">
            <span class="bh-brand-mark"><img src="{{ asset('site/images/logo.png') }}" alt="{{ config('app.name') }} logo"></span>
            <span>{{ config('app.name') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bhNavbarNav" aria-controls="bhNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="bhNavbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.home') ? 'active' : '' }}" href="{{ route('site.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.services') ? 'active' : '' }}" href="{{ route('site.services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.industries') ? 'active' : '' }}" href="{{ route('site.industries') }}">Industries</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.process') ? 'active' : '' }}" href="{{ route('site.process') }}">Process</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.products.*') ? 'active' : '' }}" href="{{ route('site.products.index') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.companies.*') ? 'active' : '' }}" href="{{ route('site.companies.index') }}">Companies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('site.faqs') ? 'active' : '' }}" href="{{ route('site.faqs') }}">FAQs</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-bh-accent btn-sm" href="#bhContact">Get in Touch</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
