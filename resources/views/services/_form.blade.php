@php
    $isEdit = isset($service);
@endphp

<div class="mb-3">
    <label class="form-label" for="icon">Icon</label>
    <select
        class="form-select @error('icon') is-invalid @enderror"
        id="icon"
        name="icon"
        data-selected="{{ old('icon', $isEdit ? $service->icon : '') }}"
    >
    </select>
    @error('icon')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <div class="form-text">Search by name to find an icon from the Boxicons set.</div>
</div>

<div class="mb-3">
    <label class="form-label" for="title">Title</label>
    <input
        type="text"
        class="form-control @error('title') is-invalid @enderror"
        id="title"
        name="title"
        value="{{ old('title', $isEdit ? $service->title : '') }}"
        placeholder="Product Sourcing"
    />
    @error('title')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea
        class="form-control @error('description') is-invalid @enderror"
        id="description"
        name="description"
        rows="4"
        placeholder="Short description of this service"
    >{{ old('description', $isEdit ? $service->description : '') }}</textarea>
    @error('description')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
