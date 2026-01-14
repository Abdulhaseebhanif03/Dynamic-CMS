@extends('admin.layouts.app')

@section('title', 'Department Management')

@section('styles')
<style>
    .departments-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding: 20px;
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
    }

    .header-stats {
        display: flex;
        gap: 30px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item .number {
        display: block;
        font-size: 28px;
        font-weight: 700;
        color: var(--primary-color);
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-item .label {
        display: block;
        font-size: 12px;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .departments-table {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        overflow: hidden;
    }

    .table-header {
        background: var(--light-bg);
        padding: 15px 20px;
        border-bottom: 2px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .department-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .department-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-light);
        transition: background 0.2s ease;
        cursor: move;
    }

    .department-item:hover {
        background: var(--light-bg);
    }

    .department-item:last-child {
        border-bottom: none;
    }

    .department-item.hidden {
        opacity: 0.5;
    }

    .drag-handle {
        font-size: 18px;
        color: var(--text-light);
        margin-right: 15px;
        cursor: grab;
    }

    .drag-handle:active {
        cursor: grabbing;
    }

    .department-info {
        flex: 1;
    }

    .department-name {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 3px;
    }

    .department-endpoint {
        font-size: 12px;
        color: var(--text-light);
        font-family: 'Courier New', monospace;
    }

    .department-badge {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
        margin-right: 10px;
    }

    .badge-api {
        background: #e3f2fd;
        color: #1976d2;
    }

    .badge-visible {
        background: #d4edda;
        color: #155724;
    }

    .badge-hidden {
        background: #f8d7da;
        color: #721c24;
    }

    .visibility-toggle {
        position: relative;
        width: 50px;
        height: 26px;
        margin-right: 15px;
    }

    .visibility-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.3s;
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background-color: var(--success-color);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: var(--text-light);
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-state h3 {
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-light);
        margin-bottom: 25px;
    }

    .btn-group {
        display: flex;
        gap: 10px;
    }
</style>
@endsection

@section('content')
<div class="admin-content-header">
    <div class="header-left">
        <h1><i class="fas fa-university"></i> Department Management</h1>
        <p>Manage synced departments from external APIs</p>
    </div>
    <div class="header-actions">
        <div class="btn-group">
            <a href="{{ route('admin.departments.variables') }}" class="btn btn-secondary">
                <i class="fas fa-code"></i> Manage Variables
            </a>
            <form action="{{ route('admin.departments.resync') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sync"></i> Resync All
                </button>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="admin-content-body">
    @php
        $visibleCount = count(array_filter($departments, fn($d) => $d['is_visible'] ?? true));
        $hiddenCount = count($departments) - $visibleCount;
    @endphp

    @if(count($departments) > 0)
        <!-- Stats Header -->
        <div class="departments-header">
            <div class="header-stats">
                <div class="stat-item">
                    <span class="number">{{ count($departments) }}</span>
                    <span class="label">Total Departments</span>
                </div>
                <div class="stat-item">
                    <span class="number">{{ $visibleCount }}</span>
                    <span class="label">Visible</span>
                </div>
                <div class="stat-item">
                    <span class="number">{{ $hiddenCount }}</span>
                    <span class="label">Hidden</span>
                </div>
            </div>
            <div>
                <button class="btn btn-sm btn-success" onclick="showAll()">
                    <i class="fas fa-eye"></i> Show All
                </button>
                <button class="btn btn-sm btn-secondary" onclick="hideAll()">
                    <i class="fas fa-eye-slash"></i> Hide All
                </button>
            </div>
        </div>

        <!-- Departments Table -->
        <div class="departments-table">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Departments (Drag to Reorder)</h3>
                <small style="color: var(--text-light);">
                    <i class="fas fa-info-circle"></i> Drag and drop to change menu order
                </small>
            </div>

            <ul class="department-list" id="departmentList">
                @foreach($departments as $dept)
                <li class="department-item {{ !($dept['is_visible'] ?? true) ? 'hidden' : '' }}"
                    data-endpoint="{{ $dept['endpoint'] }}">
                    <span class="drag-handle">
                        <i class="fas fa-grip-vertical"></i>
                    </span>

                    <div class="department-info">
                        <div class="department-name">{{ $dept['school_name'] }}</div>
                        <div class="department-endpoint">/{{ $dept['endpoint'] }}</div>
                    </div>

                    <span class="department-badge badge-api">{{ $dept['api_slug'] ?? 'Unknown' }}</span>

                    <label class="visibility-toggle">
                        <input type="checkbox"
                               class="visibility-checkbox"
                               data-endpoint="{{ $dept['endpoint'] }}"
                               {{ ($dept['is_visible'] ?? true) ? 'checked' : '' }}
                               onchange="toggleVisibility('{{ $dept['endpoint'] }}', this.checked)">
                        <span class="toggle-slider"></span>
                    </label>

                    <span class="department-badge {{ ($dept['is_visible'] ?? true) ? 'badge-visible' : 'badge-hidden' }}">
                        {{ ($dept['is_visible'] ?? true) ? 'Visible' : 'Hidden' }}
                    </span>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Variables Section -->
        @if(count($variables) > 0)
        <div class="departments-table" style="margin-top: 25px;">
            <div class="table-header">
                <h3><i class="fas fa-code"></i> Active Variables</h3>
                <a href="{{ route('admin.departments.variables') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Manage
                </a>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    @foreach($variables as $key => $value)
                    <div style="padding: 12px; background: var(--light-bg); border-radius: 5px; border-left: 3px solid var(--primary-color);">
                        <div style="font-family: 'Courier New', monospace; font-size: 12px; color: var(--text-light); margin-bottom: 5px;">
                            {{ $key }}
                        </div>
                        <div style="font-weight: 600; color: var(--text-dark);">
                            {{ $value }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    @else
        <div class="departments-table">
            <div class="empty-state">
                <i class="fas fa-university"></i>
                <h3>No Departments Synced Yet</h3>
                <p>Register an API and sync departments to get started</p>
                <div class="btn-group" style="justify-content: center;">
                    <a href="{{ route('admin.api-registry.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plug"></i> Manage APIs
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const departmentList = document.getElementById('departmentList');

    if (departmentList) {
        // Initialize Sortable for drag and drop
        new Sortable(departmentList, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function(evt) {
                updateOrder();
            }
        });
    }
});

function toggleVisibility(endpoint, visible) {
    fetch('{{ route("admin.departments.update-visibility") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            endpoint: endpoint,
            visible: visible
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update visual state
            const item = document.querySelector(`[data-endpoint="${endpoint}"]`);
            const badge = item.querySelector('.badge-visible, .badge-hidden');

            if (visible) {
                item.classList.remove('hidden');
                badge.className = 'department-badge badge-visible';
                badge.textContent = 'Visible';
            } else {
                item.classList.add('hidden');
                badge.className = 'department-badge badge-hidden';
                badge.textContent = 'Hidden';
            }

            // Update stats
            location.reload();
        } else {
            alert('Failed to update visibility');
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function updateOrder() {
    const items = document.querySelectorAll('.department-item');
    const order = Array.from(items).map(item => item.dataset.endpoint);

    fetch('{{ route("admin.departments.update-order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            order: order
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message briefly
            const alert = document.createElement('div');
            alert.className = 'alert alert-success';
            alert.innerHTML = '<i class="fas fa-check-circle"></i> Order updated successfully!';
            alert.style.position = 'fixed';
            alert.style.top = '20px';
            alert.style.right = '20px';
            alert.style.zIndex = '9999';
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 2000);
        }
    })
    .catch(error => {
        alert('Error updating order: ' + error.message);
    });
}

function showAll() {
    const checkboxes = document.querySelectorAll('.visibility-checkbox');
    checkboxes.forEach(checkbox => {
        if (!checkbox.checked) {
            checkbox.checked = true;
            toggleVisibility(checkbox.dataset.endpoint, true);
        }
    });
}

function hideAll() {
    const checkboxes = document.querySelectorAll('.visibility-checkbox');
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.checked = false;
            toggleVisibility(checkbox.dataset.endpoint, false);
        }
    });
}
</script>
@endsection
