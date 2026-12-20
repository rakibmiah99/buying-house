@php
    $isEdit = isset($faq);
@endphp

<div class="mb-3">
    <label class="form-label" for="question">Question</label>
    <textarea
        class="form-control @error('question') is-invalid @enderror"
        id="question"
        name="question"
        rows="2"
        placeholder="What is your minimum order quantity?"
    >{{ old('question', $isEdit ? $faq->question : '') }}</textarea>
    @error('question')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="form-label" for="answer">Answer</label>
    <textarea
        class="form-control summernote @error('answer') is-invalid @enderror"
        id="answer"
        name="answer"
    >{{ old('answer', $isEdit ? $faq->answer : '') }}</textarea>
    @error('answer')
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
        value="{{ old('position', $isEdit ? $faq->position : '') }}"
        placeholder="0"
    />
    <div class="form-text">Controls display order (lower shows first). Leave blank to show last.</div>
    @error('position')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
