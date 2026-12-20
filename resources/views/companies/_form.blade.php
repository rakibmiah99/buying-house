@php
    $isEdit = isset($company);
@endphp

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input
        type="text"
        class="form-control @error('name') is-invalid @enderror"
        id="name"
        name="name"
        value="{{ old('name', $isEdit ? $company->name : '') }}"
        placeholder="Buying House Ltd."
    />
    @error('name')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea
        class="form-control @error('description') is-invalid @enderror"
        id="description"
        name="description"
        rows="3"
        placeholder="Short summary shown on listings"
    >{{ old('description', $isEdit ? $company->description : '') }}</textarea>
    @error('description')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="about">About</label>
    <textarea
        class="form-control @error('about') is-invalid @enderror"
        id="about"
        name="about"
        rows="5"
        placeholder="Detailed company profile"
    >{{ old('about', $isEdit ? $company->about : '') }}</textarea>
    @error('about')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="address">Address</label>
        <textarea
            class="form-control @error('address') is-invalid @enderror"
            id="address"
            name="address"
            rows="2"
            placeholder="Street, City, Country"
        >{{ old('address', $isEdit ? $company->address : '') }}</textarea>
        @error('address')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="contact">Contact</label>
        <input
            type="text"
            class="form-control @error('contact') is-invalid @enderror"
            id="contact"
            name="contact"
            value="{{ old('contact', $isEdit ? $company->contact : '') }}"
            placeholder="+880 1XXXXXXXXX"
        />
        @error('contact')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="email">Email</label>
        <input
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email', $isEdit ? $company->email : '') }}"
            placeholder="info@company.com"
        />
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4 mt-4">
    <label class="form-label" for="banner">Banner Image</label>
    <input
        type="file"
        accept="image/*"
        class="form-control @error('banner') is-invalid @enderror"
        id="banner"
        name="banner"
    />
    <div class="form-text">PNG/JPG up to 4MB.</div>
    @error('banner')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <div class="mt-3">
        <img id="banner-preview" src="{{ $isEdit && $company->banner ? asset('storage/' . $company->banner) : '' }}"
             class="rounded @if (! ($isEdit && $company->banner)) d-none @endif" style="max-width: 320px; max-height: 180px; object-fit: cover;" alt="Preview" />
    </div>

    @if ($isEdit && $company->banner)
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" value="1" id="remove_banner" name="remove_banner">
            <label class="form-check-label" for="remove_banner">
                Remove current banner
            </label>
        </div>
    @endif
</div>

<hr class="my-4" />

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Products &amp; Services</h5>
    <button type="button" class="btn btn-sm btn-primary" id="add-product">
        <i class="bx bx-plus"></i> Add Item
    </button>
</div>

<div id="products-container">
    @php $existingProducts = old('product_and_services', $isEdit ? ($company->product_and_services ?? []) : []); @endphp
    @forelse ($existingProducts as $product)
        <div class="input-group mb-2 product-row">
            <input type="text" class="form-control" name="product_and_services[]" value="{{ $product }}" placeholder="e.g. Garment Sourcing" />
            <button type="button" class="btn btn-outline-danger remove-product"><i class="bx bx-trash"></i></button>
        </div>
    @empty
    @endforelse
</div>

<template id="product-row-template">
    <div class="input-group mb-2 product-row">
        <input type="text" class="form-control" name="product_and_services[]" placeholder="e.g. Garment Sourcing" />
        <button type="button" class="btn btn-outline-danger remove-product"><i class="bx bx-trash"></i></button>
    </div>
</template>
@error('product_and_services.*')
    <div class="text-danger small">{{ $message }}</div>
@enderror
