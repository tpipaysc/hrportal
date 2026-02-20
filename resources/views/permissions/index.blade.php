@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0 text-gray-800">Role Permissions Management</h1>
            <p class="text-muted">Manage permissions for all roles. Click on a role to edit its permissions.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Permissions Matrix Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Permissions Overview</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Permission</th>
                            @foreach($roles as $role)
                                <th class="text-center">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $group => $groupPermissions)
                            <tr class="table-secondary">
                                <td colspan="{{ $roles->count() + 1 }}">
                                    <strong class="text-uppercase">{{ $group }} Permissions</strong>
                                </td>
                            </tr>
                            @foreach($groupPermissions as $permission)
                                <tr>
                                    <td>{{ ucfirst($permission->name) }}</td>
                                    @foreach($roles as $role)
                                        <td class="text-center">
                                            @if($role->hasPermissionTo($permission->name))
                                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                            @else
                                                <i class="bi bi-x-circle text-danger fs-5"></i>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Role Cards with Edit Modal Buttons -->
    <div class="row">
        @foreach($roles as $role)
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</h5>
                        <span class="badge bg-light text-dark">{{ $role->permissions->count() }} permissions</span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">Current permissions:</p>
                        <div class="mb-3" style="max-height: 150px; overflow-y: auto;">
                            @forelse($role->permissions as $perm)
                                <span class="badge bg-success me-1 mb-1">{{ $perm->name }}</span>
                            @empty
                                <span class="text-muted">No permissions assigned</span>
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#editPermissionsModal{{ $role->id }}">
                            <i class="bi bi-pencil-square me-2"></i>Edit Permissions
                        </button>
                    </div>
                </div>
            </div>

            <!-- Edit Permissions Modal -->
            <div class="modal fade" id="editPermissionsModal{{ $role->id }}" tabindex="-1" aria-labelledby="editPermissionsModalLabel{{ $role->id }}" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="editPermissionsModalLabel{{ $role->id }}">
                                <i class="bi bi-shield-check me-2"></i>Edit Permissions - {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('permissions.update', $role) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-0">
                                <!-- Fixed header with action buttons -->
                                <div class="sticky-top bg-light border-bottom p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button type="button" class="btn btn-sm btn-success me-2" onclick="selectAllPermissions({{ $role->id }})">
                                                <i class="bi bi-check-all me-1"></i>Select All
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAllPermissions({{ $role->id }})">
                                                <i class="bi bi-x-lg me-1"></i>Deselect All
                                            </button>
                                        </div>
                                        <small class="text-muted">
                                            {{ $role->permissions->count() }} of {{ $permissions->flatten()->count() }} permissions assigned
                                        </small>
                                    </div>
                                </div>

                                <!-- Scrollable permissions content -->
                                <div class="permissions-content" style="max-height: 60vh; overflow-y: auto;">
                                    <div class="p-3">
                                        @foreach($permissions as $group => $groupPermissions)
                                            <div class="card mb-3 border-0 shadow-sm">
                                                <div class="card-header bg-secondary text-white py-2 d-flex justify-content-between align-items-center">
                                                    <span class="text-uppercase fw-bold">{{ $group }}</span>
                                                    <button type="button" class="btn btn-sm btn-light" onclick="toggleGroup('{{ $group }}_{{ $role->id }}')">
                                                        Toggle All
                                                    </button>
                                                </div>
                                                <div class="card-body p-3">
                                                    <div class="row g-2">
                                                        @foreach($groupPermissions as $permission)
                                                            <div class="col-md-6 col-lg-4">
                                                                <div class="form-check">
                                                                    <input class="form-check-input permission-checkbox-{{ $role->id }} group-{{ $group }}_{{ $role->id }}" 
                                                                           type="checkbox"
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->name }}"
                                                                           id="modal_perm_{{ $role->id }}_{{ $permission->id }}"
                                                                           {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                                    <label class="form-check-label small" for="modal_perm_{{ $role->id }}_{{ $permission->id }}">
                                                                        {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>Save Permissions
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Custom CSS for better modal behavior -->
<style>
.modal-xl {
    max-width: 90%;
    width: 1200px;
}

.permissions-content::-webkit-scrollbar {
    width: 8px;
}

.permissions-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.permissions-content::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.permissions-content::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.sticky-top {
    z-index: 1020;
}

@media (max-width: 768px) {
    .modal-xl {
        max-width: 95%;
        width: 100%;
        margin: 0.5rem;
    }
    
    .permissions-content {
        max-height: 50vh !important;
    }
}
</style>

<script>
function selectAllPermissions(roleId) {
    document.querySelectorAll('.permission-checkbox-' + roleId).forEach(function(checkbox) {
        checkbox.checked = true;
    });
    updatePermissionCount(roleId);
}

function deselectAllPermissions(roleId) {
    document.querySelectorAll('.permission-checkbox-' + roleId).forEach(function(checkbox) {
        checkbox.checked = false;
    });
    updatePermissionCount(roleId);
}

function toggleGroup(groupClass) {
    const checkboxes = document.querySelectorAll('.group-' + groupClass);
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = !allChecked;
    });
    // Update count for all checkboxes in this role
    const roleId = groupClass.split('_').pop();
    updatePermissionCount(roleId);
}

function updatePermissionCount(roleId) {
    const totalCheckboxes = document.querySelectorAll('.permission-checkbox-' + roleId).length;
    const checkedCheckboxes = document.querySelectorAll('.permission-checkbox-' + roleId + ':checked').length;
    
    // Update the counter in the modal header
    const modal = document.getElementById('editPermissionsModal' + roleId);
    if (modal) {
        const counterElement = modal.querySelector('.text-muted');
        if (counterElement) {
            counterElement.textContent = `${checkedCheckboxes} of ${totalCheckboxes} permissions assigned`;
        }
    }
}

// Add event listeners to update counts when checkboxes are changed
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('permission-checkbox')) {
        const roleId = e.target.className.match(/permission-checkbox-(\d+)/)[1];
        updatePermissionCount(roleId);
    }
});
</script>
@endsection
