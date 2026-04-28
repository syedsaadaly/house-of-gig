@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">{{ $page->name }} - Listable Sections</h5>
            </div>
            <div class="col-auto">
                @if ($page->is_cms == 0)
                    <a href="{{ route('admin.cms-builder.page.view', $page->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit Page Content
                    </a>
                    <a href="{{ route('admin.cms-builder.pages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Pages
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

@if($listableSections->count() > 0)
<div class="card">
    <div class="card-body">
        <ul class="nav nav-tabs" id="sectionTabs" role="tablist">
            @foreach($listableSections as $index => $section)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $index === 0 ? 'active' : '' }}"
                        id="tab-{{ $section->id }}"
                        data-bs-toggle="tab"
                        data-bs-target="#content-{{ $section->id }}"
                        type="button"
                        role="tab"
                        aria-controls="content-{{ $section->id }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                    {{ $section->section_name }}
                    <span class="badge bg-secondary ms-1">{{ $section->items_count }}</span>
                </button>
            </li>
            @endforeach
        </ul>

        <div class="tab-content" id="sectionTabsContent">
            @foreach($listableSections as $index => $section)
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                 id="content-{{ $section->id }}"
                 role="tabpanel"
                 aria-labelledby="tab-{{ $section->id }}">

                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h5 class="mb-0">{{ $section->section_name }} Items</h5>
                    @if ($section->section_type != 'form')                        
                        <a href="{{ route('admin.cms-builder.pages.sections.items.create', [$page->id, $section->id]) }}"
                        class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New Item
                        </a>
                    @endif
                </div>

                @if($section->items && $section->items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th width="50">#</th>
                                @foreach($section->fields as $field)
                                <th>{{ $field->field_name }}</th>
                                @endforeach
                                <th width="120">Order</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($section->items as $itemIndex => $item)
                            <tr>
                                <td>{{ $itemIndex + 1 }}</td>
                                @foreach($section->fields as $field)
                                <td>
                                    @php
                                        $fieldData = $item->fieldData->where('page_section_field_id', $field->id)->first();
                                        $media = $fieldData?->getFirstMedia('section-items') ?? null;
                                    @endphp

                                    @if($field->field_type === 'image' && $fieldData && $fieldData->value && !is_null($media))
                                        <img src="{{ $media->getUrl('icon') }}"
                                             alt="{{ $field->field_name }}"
                                             class="img-thumbnail"
                                             style="max-height: 50px; max-width: 80px;">
                                    @elseif($field->field_type === 'textarea' && $fieldData)
                                        {!! Str::limit(strip_tags($fieldData->value), 80) !!}
                                    @elseif($fieldData && $fieldData->value)
                                        {{ Str::limit($fieldData->value, 50) }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                @endforeach
                                <td>
                                    <span class="badge bg-secondary">{{ $item->order }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if ($section->section_type != 'form')                        
                                            <a href="{{ route('admin.cms-builder.pages.sections.items.edit', [$page->id, $section->id, $item->id]) }}"
                                            class="btn btn-outline-primary"
                                            title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <button type="button"
                                                class="btn btn-outline-danger delete-item "
                                                data-id="{{ $item->id }}"
                                                data-section-id="{{ $section->id }}"
                                                data-name="Item #{{ $item->id }}"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5>No Items Found</h5>
                    <p class="text-muted mb-4">No items have been created for this section yet.</p>
                    <a href="{{ route('admin.cms-builder.pages.sections.items.create', [$page->id, $section->id]) }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Create First Item
                    </a>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@else
<div class="card">
    <div class="card-body">
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h4>No Listable Sections</h4>
            <p class="text-muted">This page doesn't have any listable sections.</p>
            <a href="{{ route('admin.cms-builder.page.view', $page->id) }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Page Content
            </a>
        </div>
    </div>
</div>
@endif

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('custom-script')
<script>
    $(document).ready(function() {
        var triggerTabList = [].slice.call(document.querySelectorAll('#sectionTabs button'))
        triggerTabList.forEach(function (triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl)

            triggerEl.addEventListener('click', function (event) {
                event.preventDefault()
                tabTrigger.show()
            })
        });

        $('.delete-item').on('click', function() {
            const itemId = $(this).data('id');
            const sectionId = $(this).data('section-id');
            const itemName = $(this).data('name');

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete ${itemName}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('#delete-form');
                    const deleteUrl = `{{ route('admin.cms-builder.pages.sections.items.destroy', ['page' => $page->id, 'section' => 'SECTION_ID', 'item' => 'ITEM_ID']) }}`
                        .replace('SECTION_ID', sectionId)
                        .replace('ITEM_ID', itemId);
                    form.attr('action', deleteUrl);
                    form.submit();
                }
            });
        });

        $('.table tr').hover(
            function() {
                $(this).addClass('table-active');
            },
            function() {
                $(this).removeClass('table-active');
            }
        );
    });
</script>
@endpush

@push('custom-style')
<style>
    .nav-tabs .nav-link {
        border: 1px solid transparent;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        font-weight: 500;
        color: #6c757d;
        transition: all 0.15s ease-in-out;
    }

    .nav-tabs .nav-link:hover {
        border-color: #e9ecef #e9ecef #dee2e6;
        color: #495057;
    }

    .nav-tabs .nav-link.active {
        color: #0d6efd;
        background-color: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
        font-weight: 600;
    }

    .tab-content {
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 0.375rem 0.375rem;
        padding: 1.5rem;
        background-color: #fff;
    }

    .table th {
        border-top: none;
        font-weight: 600;
        background-color: #f8f9fa;
    }

    .img-thumbnail {
        padding: 0.25rem;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
    }
</style>
@endpush
