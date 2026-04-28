@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Create New Role</h5>
                <p class="text-muted mb-0">Add a new role with permissions</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Roles
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.roles.store') }}" method="POST">
    @csrf

    <div class="card">
        <div class="card-header bg-light">
            <h6 class="mb-0">Role Details</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Role Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter role name (e.g., admin, manager)"
                               required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Use lowercase letters and underscores (e.g., admin, content_manager)
                        </small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Guard Name
                        </label>
                        <select class="form-select @error('guard_name') is-invalid @enderror" name="guard_name">
                            <option value="web" {{ old('guard_name', 'web') == 'web' ? 'selected' : '' }}>Web</option>
                            <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>API</option>
                            <option value="admin" {{ old('guard_name') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('guard_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Assign Permissions <span class="text-danger">*</span>
                        </label>
                        
                        @error('permissions')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        
                        <select class="form-select @error('permissions') is-invalid @enderror" 
                                name="permissions[]" 
                                id="permissions-select" 
                                multiple="multiple" 
                                required>
                            @foreach($permissions->groupBy(function($item) {
                                $parts = explode('.', $item->name);
                                return $parts[0] ?? 'general';
                            }) as $group => $groupPermissions)
                                <optgroup label="{{ ucfirst($group) }}">
                                    @foreach($groupPermissions as $permission)
                                        <option value="{{ $permission->id }}" 
                                                {{ in_array($permission->id, old('permissions', [])) ? 'selected' : '' }}>
                                            {{ $permission->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('permissions')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Select one or more permissions. You can search by permission name.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row justify-content-between align-items-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Create Role</h5>
                    <p class="text-muted mb-0">Save this role with selected permissions</p>
                </div>
                <div class="col-auto">
                    <button type="reset" class="btn btn-secondary me-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Role
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('custom-script')
<script>
    $(document).ready(function() {
        $('#permissions-select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select permissions...',
            allowClear: true,
            width: '100%',
            closeOnSelect: false,
            templateResult: formatPermission,
            templateSelection: formatPermissionSelection
        });

        function formatPermission(permission) {
            if (!permission.id) {
                return permission.text;
            }
            
            var $permission = $(
                '<div class="permission-item">' + 
                    '<span>' + permission.text + '</span>' +
                '</div>'
            );
            return $permission;
        }

        function formatPermissionSelection(permission) {
            if (!permission.id) {
                return permission.text;
            }
            
            var text = permission.text;
            text = text.split('›').pop() || text;
            return text.trim();
        }

        $('input[name="name"]').on('blur', function() {
            let value = $(this).val().trim().toLowerCase();
            value = value.replace(/\s+/g, '_');
            value = value.replace(/[^a-z0-9_]/g, '');
            $(this).val(value);
        });

        $('form').on('submit', function(e) {
            const permissions = $('#permissions-select').val();
            if (!permissions || permissions.length === 0) {
                e.preventDefault();
                $('#permissions-select').addClass('is-invalid');
                $('#permissions-select').after('<div class="invalid-feedback d-block">Please select at least one permission.</div>');
                $('#permissions-select').focus();
            }
        });

        $('#permissions-select').on('change', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        });
    });
</script>


@endpush