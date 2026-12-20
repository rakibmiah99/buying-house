<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold">{{ config('app.name') }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Website</span>
        </li>
        <li class="menu-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <a href="{{ route('services.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase"></i>
                <div>Services</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('industries.*') ? 'active' : '' }}">
            <a href="{{ route('industries.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div>Industries</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('companies.*') ? 'active' : '' }}">
            <a href="{{ route('companies.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-buildings"></i>
                <div>Companies</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('factory-images.*') ? 'active' : '' }}">
            <a href="{{ route('factory-images.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-images"></i>
                <div>Factory Images</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('product-categories.*') ? 'active' : '' }}">
            <a href="{{ route('product-categories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-category"></i>
                <div>Product Categories</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <a href="{{ route('products.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <div>Products</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('processes.*') ? 'active' : '' }}">
            <a href="{{ route('processes.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-git-repo-forked"></i>
                <div>Processes</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('faqs.*') ? 'active' : '' }}">
            <a href="{{ route('faqs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-help-circle"></i>
                <div>FAQs</div>
            </a>
        </li>
    </ul>
</aside>
