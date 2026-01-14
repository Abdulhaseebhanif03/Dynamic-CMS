@extends('admin.layouts.app')

@section('title', 'Page Sections Manager')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Page Sections Manager</h1>
            <p class="text-muted mb-0">Build pages by adding and arranging components</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Left Sidebar - Component Library -->
        <div class="col-md-3">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-puzzle-piece"></i> Component Library</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="componentLibrary">
                        @foreach($availableComponents->groupBy('category') as $category => $categoryComponents)
                            <div class="list-group-item bg-light fw-bold">
                                {{ ucfirst($category) }}
                            </div>
                            @foreach($categoryComponents as $component)
                                <a href="#" class="list-group-item list-group-item-action add-component"
                                   data-component-id="{{ $component->id }}"
                                   data-component-name="{{ $component->name }}">
                                    <i class="fas fa-plus-circle text-success me-2"></i>
                                    {{ $component->name }}
                                    <small class="text-muted d-block">{{ $component->slug }}</small>
                                </a>
                            @endforeach
                        @endforeach

                        @if($availableComponents->isEmpty())
                            <div class="list-group-item text-center py-4">
                                <p class="text-muted mb-2">No components available</p>
                                <a href="{{ route('component-library.index') }}" class="btn btn-sm btn-primary">
                                    Go to Component Library
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content - Page Sections -->
        <div class="col-md-9">
            <!-- Page Selector -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <label for="pageSelector" class="form-label fw-bold">Select Page:</label>
                            <select id="pageSelector" class="form-select">
                                @foreach($pageOptions as $page)
                                    <option value="{{ $page }}" {{ $page === $pageSlug ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('-', ' ', $page)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-outline-secondary" id="previewPage">
                                <i class="fas fa-eye"></i> Preview Page
                            </button>
                            <button class="btn btn-success" id="saveOrder">
                                <i class="fas fa-save"></i> Save Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sections List -->
            <div id="sectionsContainer">
                @forelse($sections as $section)
                    <div class="card mb-3 section-card" data-section-id="{{ $section->id }}">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-grip-vertical text-muted me-3 drag-handle" style="cursor: move;"></i>
                                <div>
                                    <h6 class="mb-0">{{ $section->component->name }}</h6>
                                    <small class="text-muted">{{ $section->component->category }}</small>
                                </div>
                            </div>

                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary edit-section" data-section-id="{{ $section->id }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-outline-info preview-section" data-section-id="{{ $section->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-{{ $section->is_visible ? 'warning' : 'success' }} toggle-visibility"
                                        data-section-id="{{ $section->id }}"
                                        data-visible="{{ $section->is_visible ? '1' : '0' }}">
                                    <i class="fas fa-{{ $section->is_visible ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                                <button class="btn btn-outline-secondary duplicate-section" data-section-id="{{ $section->id }}">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button class="btn btn-outline-danger delete-section" data-section-id="{{ $section->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        @if(!$section->is_visible)
                            <div class="card-body bg-light">
                                <p class="mb-0 text-muted"><i class="fas fa-eye-slash"></i> This section is hidden</p>
                            </div>
                        @endif

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Component Path:</small>
                                    <p class="mb-0"><code>{{ $section->component->component_path }}</code></p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Sort Order:</small>
                                    <p class="mb-0">{{ $section->sort_order }}</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Last Updated:</small>
                                    <p class="mb-0">{{ $section->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-layer-group fa-4x text-muted mb-3"></i>
                            <h4>No Sections Yet</h4>
                            <p class="text-muted">Add components from the library on the left to build your page.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editSectionContent">
                <div class="text-center py-4">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveSectionBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const pageSlug = '{{ $pageSlug }}';
    let editModal = new bootstrap.Modal(document.getElementById('editSectionModal'));

    // Page selector change
    document.getElementById('pageSelector').addEventListener('change', function() {
        window.location.href = '{{ route("admin.page-sections.index") }}?page_slug=' + this.value;
    });

    // Make sections sortable
    const sectionsContainer = document.getElementById('sectionsContainer');
    if (sectionsContainer.children.length > 0) {
        new Sortable(sectionsContainer, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                // Auto-save order after drag
                saveOrder();
            }
        });
    }

    // Add component
    document.querySelectorAll('.add-component').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const componentId = this.dataset.componentId;
            const componentName = this.dataset.componentName;

            if (confirm(`Add "${componentName}" to this page?`)) {
                fetch('{{ route("admin.page-sections.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        page_slug: pageSlug,
                        component_id: componentId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error adding component');
                    }
                });
            }
        });
    });

    // Edit section
    document.querySelectorAll('.edit-section').forEach(btn => {
        btn.addEventListener('click', function() {
            const sectionId = this.dataset.sectionId;
            window.location.href = `/admin/page-sections/${sectionId}/edit`;
        });
    });

    // Toggle visibility
    document.querySelectorAll('.toggle-visibility').forEach(btn => {
        btn.addEventListener('click', function() {
            const sectionId = this.dataset.sectionId;

            fetch(`/admin/page-sections/${sectionId}/toggle-visibility`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });

    // Duplicate section
    document.querySelectorAll('.duplicate-section').forEach(btn => {
        btn.addEventListener('click', function() {
            const sectionId = this.dataset.sectionId;

            if (confirm('Duplicate this section?')) {
                fetch(`/admin/page-sections/${sectionId}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Delete section
    document.querySelectorAll('.delete-section').forEach(btn => {
        btn.addEventListener('click', function() {
            const sectionId = this.dataset.sectionId;

            if (confirm('Are you sure you want to delete this section?')) {
                fetch(`/admin/page-sections/${sectionId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Save order
    function saveOrder() {
        const sectionIds = Array.from(document.querySelectorAll('.section-card'))
            .map(card => parseInt(card.dataset.sectionId));

        fetch('{{ route("admin.page-sections.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                section_ids: sectionIds
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast('Order saved successfully!', 'success');
            }
        });
    }

    document.getElementById('saveOrder').addEventListener('click', saveOrder);

    function showToast(message, type = 'info') {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => toast.remove(), 3000);
    }
});
</script>
@endpush