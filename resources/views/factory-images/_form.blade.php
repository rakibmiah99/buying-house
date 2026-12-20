@php
    $isEdit = isset($factoryImage);
@endphp

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input
        type="text"
        class="form-control @error('name') is-invalid @enderror"
        id="name"
        name="name"
        value="{{ old('name', $isEdit ? $factoryImage->name : '') }}"
        placeholder="Factory name (optional)"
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
        value="{{ old('position', $isEdit ? $factoryImage->position : '') }}"
        placeholder="0"
    />
    <div class="form-text">Controls display order (lower shows first). Leave blank to show last.</div>
    @error('position')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="form-label" for="image">Image</label>
    <input
        type="file"
        accept="image/*"
        class="form-control @error('image') is-invalid @enderror"
        id="image"
        name="image"
    />
    <div class="form-text">PNG/JPG up to 4MB.{{ $isEdit ? ' Leave blank to keep the current image.' : '' }}</div>
    @error('image')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <div class="mt-3">
        <img id="image-preview" src="{{ $isEdit ? asset('storage/' . $factoryImage->image) : '' }}"
             class="rounded @if (! $isEdit) d-none @endif" style="max-width: 220px; max-height: 160px; object-fit: cover;" alt="Preview" />
    </div>
</div>
