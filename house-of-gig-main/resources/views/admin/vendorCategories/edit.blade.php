@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-4">Edit Vendor Category</h5>

        <form method="POST"
              action="{{ route('admin.vendorcategories.update', $category->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $category->name }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sub Categories</label>

                <select name="sub_categories[]" class="form-control select2" multiple>
                    @foreach($subCategories as $sub)
                        <option value="{{ $sub->name }}"
                            {{ in_array($sub->name, $selectedSubCategories) ? 'selected' : '' }}>
                            {{ ucwords($sub->name) }}
                        </option>
                    @endforeach
                </select>

                <small class="text-muted">
                    You can add new sub-categories by typing and pressing Enter
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $category->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$category->status ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox"
                       name="is_featured"
                       value="1"
                       class="form-check-input"
                       id="is_featured"
                       {{ $category->is_feature ? 'checked' : '' }}>
                <label class="form-check-label" for="is_featured">
                    Is Featured Category
                </label>
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if($category->getFirstMediaUrl('category_image'))
                    <img src="{{ $category->getFirstMediaUrl('category_image') }}"
                         class="mt-2 rounded"
                         width="80">
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Zoom Image</label>
                <input type="file" name="zoom_image" class="form-control">

                @if($category->getFirstMediaUrl('category_zoom_image'))
                    <img src="{{ $category->getFirstMediaUrl('category_zoom_image') }}"
                         class="mt-2 rounded"
                         width="80">
                @endif
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.vendorcategories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@push('custom-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('custom-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $('.select2').select2({
        placeholder: 'Select or add sub categories',
        tags: true,
        width: '100%'
    });
</script>
@endpush
