@php
    $isEdit = isset($product);
@endphp

<div class="mb-3">
    <label class="form-label" for="product_category_id">Category</label>
    <select
        class="form-select @error('product_category_id') is-invalid @enderror"
        id="product_category_id"
        name="product_category_id"
    >
        <option value="">Select a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('product_category_id', $isEdit ? $product->product_category_id : '') === $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('product_category_id')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input
        type="text"
        class="form-control @error('name') is-invalid @enderror"
        id="name"
        name="name"
        value="{{ old('name', $isEdit ? $product->name : '') }}"
        placeholder="100% Cotton T-Shirt"
    />
    @error('name')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="form-label" for="description">Description</label>
    <textarea
        class="form-control summernote @error('description') is-invalid @enderror"
        id="description"
        name="description"
    >{{ old('description', $isEdit ? $product->description : '') }}</textarea>
    @error('description')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<hr class="my-4" />

@if ($isEdit && $product->images->isNotEmpty())
    <div class="mb-4">
        <label class="form-label d-block">Existing Images</label>
        <div class="row g-3" id="existing-images">
            @foreach ($product->images as $image)
                <div class="col-auto text-center">
                    <img src="{{ asset('storage/' . $image->image) }}" class="rounded mb-1" style="width: 100px; height: 100px; object-fit: cover;" alt="" />
                    <div class="form-check d-flex align-items-center justify-content-center gap-1">
                        <input class="form-check-input" type="checkbox" value="{{ $image->id }}" name="remove_images[]" id="remove_image_{{ $image->id }}">
                        <label class="form-check-label small text-danger" for="remove_image_{{ $image->id }}">Remove</label>
                    </div>
                    <div class="form-check d-flex align-items-center justify-content-center gap-1">
                        <input class="form-check-input thumbnail-radio" type="radio" name="thumbnail" value="existing_{{ $image->id }}" id="thumbnail_existing_{{ $image->id }}" @checked($image->is_thumbnail)>
                        <label class="form-check-label small" for="thumbnail_existing_{{ $image->id }}">Thumbnail</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="mb-4">
    <label class="form-label" for="images">{{ $isEdit ? 'Add More Images' : 'Images' }}</label>
    <input
        type="file"
        accept="image/*"
        multiple
        class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
        id="images"
        name="images[]"
    />
    <div class="form-text">PNG/JPG up to 4MB each. Add files one at a time or select several at once &mdash; previously added files are kept.</div>
    @error('images')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    @error('images.*')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <div id="new-images-preview" class="row g-3 mt-2"></div>
</div>
