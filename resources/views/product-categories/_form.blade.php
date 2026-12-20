@php
    $isEdit = isset($productCategory);
@endphp

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input
        type="text"
        class="form-control @error('name') is-invalid @enderror"
        id="name"
        name="name"
        value="{{ old('name', $isEdit ? $productCategory->name : '') }}"
        placeholder="Apparel"
    />
    @error('name')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="position">Position</label>
    <input
        type="number"
        class="form-control @error('position') is-invalid @enderror"
        id="position"
        name="position"
        value="{{ old('position', $isEdit ? $productCategory->position : '') }}"
        placeholder="0"
    />
    <div class="form-text">Controls display order (lower shows first). Leave blank to show last.</div>
    @error('position')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
