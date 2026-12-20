@php
    $isEdit = isset($process);
@endphp

<div class="mb-3">
    <label class="form-label" for="icon">Icon</label>
    <select
        class="form-select @error('icon') is-invalid @enderror"
        id="icon"
        name="icon"
        data-selected="{{ old('icon', $isEdit ? $process->icon : '') }}"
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
        value="{{ old('title', $isEdit ? $process->title : '') }}"
        placeholder="Sourcing"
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
        placeholder="Short description of this process"
    >{{ old('description', $isEdit ? $process->description : '') }}</textarea>
    @error('description')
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
        value="{{ old('position', $isEdit ? $process->position : '') }}"
        placeholder="0"
    />
    <div class="form-text">Controls display order (lower shows first). Leave blank to show last.</div>
    @error('position')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
