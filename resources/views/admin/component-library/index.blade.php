@extends('admin.layouts.app')

@section('title', 'Component Library')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Component Library</h1>
            <p class="text-muted mb-0">Manage reusable components for your pages</p>
        </div>
        <a href="{{ route('component-library.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Component
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter by Category -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('component-library.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">
                    All Components
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('component-library.index', ['category' => $cat]) }}"
                       class="btn btn-sm {{ request('category') === $cat ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ ucfirst($cat) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Components Grid -->
    <div class="row">
        @forelse($components as $component)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 component-card {{ !$component->is_active ? 'opacity-50' : '' }}">
                    <!-- Preview Image -->
                    @if($component->preview_image)
                        <img src="{{ asset($component->preview_image) }}" class="card-img-top" alt="{{ $component->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-puzzle-piece fa-4x text-muted"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $component->name }}</h5>
                            <span class="badge bg-{{ $component->is_active ? 'success' : 'secondary' }}">
                                {{ $component->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <p class="text-muted small mb-2">
                            <i class="fas fa-tag"></i> {{ ucfirst($component->category) }}
                        </p>

                        @if($component->description)
                            <p class="card-text small">{{ Str::limit($component->description, 100) }}</p>
                        @endif

                        <div class="small text-muted mb-3">
                            <i class="fas fa-code"></i> <code>{{ $component->component_path }}</code>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('component-library.edit', $component) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="{{ route('component-library.show', $component) }}" class="btn btn-outline-info" data-component-id="{{ $component->id }}">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>

                            <div class="btn-group btn-group-sm" role="group">
                                <form action="{{ route('component-library.toggle-active', $component) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-{{ $component->is_active ? 'warning' : 'success' }}" title="{{ $component->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-{{ $component->is_active ? 'pause' : 'play' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('component-library.destroy', $component) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this component?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light">
                        <small class="text-muted">
                            Used in {{ $component->pageSections->count() }} page(s)
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-puzzle-piece fa-4x text-muted mb-3"></i>
                        <h4>No Components Found</h4>
                        <p class="text-muted">Start by adding your first component to the library.</p>
                        <a href="{{ route('component-library.create') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus"></i> Add Component
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($components->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $components->links() }}
        </div>
    @endif
</div>

<style>
.component-card {
    transition: all 0.3s ease;
}

.component-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.component-card.opacity-50 {
    opacity: 0.6;
}
</style>
@endsection