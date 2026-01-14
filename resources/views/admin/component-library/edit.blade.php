@extends('admin.layouts.app')

@section('title', 'Edit Component')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit Component: {{ $componentLibrary->name }}</h1>
            <p class="text-muted mb-0">Update component definition</p>
        </div>
        <a href="{{ route('component-library.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Library
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('component-library.update', $componentLibrary) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Component Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Component Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $componentLibrary->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug (Auto-generated)</label>
                            <input type="text" class="form-control" value="{{ $componentLibrary->slug }}" disabled>
                            <small class="text-muted">Slug is auto-generated from the component name</small>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                <option value="sections" {{ old('category', $componentLibrary->category) === 'sections' ? 'selected' : '' }}>Sections</option>
                                <option value="hero" {{ old('category', $componentLibrary->category) === 'hero' ? 'selected' : '' }}>Hero</option>
                                <option value="about" {{ old('category', $componentLibrary->category) === 'about' ? 'selected' : '' }}>About</option>
                                <option value="features" {{ old('category', $componentLibrary->category) === 'features' ? 'selected' : '' }}>Features</option>
                                <option value="testimonials" {{ old('category', $componentLibrary->category) === 'testimonials' ? 'selected' : '' }}>Testimonials</option>
                                <option value="cta" {{ old('category', $componentLibrary->category) === 'cta' ? 'selected' : '' }}>Call to Action</option>
                                <option value="contact" {{ old('category', $componentLibrary->category) === 'contact' ? 'selected' : '' }}>Contact</option>
                                <option value="gallery" {{ old('category', $componentLibrary->category) === 'gallery' ? 'selected' : '' }}>Gallery</option>
                                <option value="team" {{ old('category', $componentLibrary->category) === 'team' ? 'selected' : '' }}>Team</option>
                                <option value="blog" {{ old('category', $componentLibrary->category) === 'blog' ? 'selected' : '' }}>Blog</option>
                                <option value="widgets" {{ old('category', $componentLibrary->category) === 'widgets' ? 'selected' : '' }}>Widgets</option>
                                <option value="other" {{ old('category', $componentLibrary->category) === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="component_path" class="form-label">Component Path <span class="text-danger">*</span></label>
                            <input type="text" name="component_path" id="component_path" class="form-control @error('component_path') is-invalid @enderror" value="{{ old('component_path', $componentLibrary->component_path) }}" required>
                            @error('component_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Blade view path without .blade.php</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $componentLibrary->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="preview_image" class="form-label">Preview Image URL</label>
                            <input type="text" name="preview_image" id="preview_image" class="form-control @error('preview_image') is-invalid @enderror" value="{{ old('preview_image', $componentLibrary->preview_image) }}">
                            @error('preview_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Default Settings (JSON)</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="formatJSON('default_settings')">
                            <i class="fas fa-magic"></i> Format
                        </button>
                    </div>
                    <div class="card-body">
                        <textarea name="default_settings" id="default_settings" class="form-control font-monospace @error('default_settings') is-invalid @enderror" rows="10">{{ old('default_settings', json_encode($componentLibrary->default_settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
                        @error('default_settings')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Default values for component fields in JSON format</small>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Editable Fields (JSON)</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="formatJSON('editable_fields')">
                            <i class="fas fa-magic"></i> Format
                        </button>
                    </div>
                    <div class="card-body">
                        <textarea name="editable_fields" id="editable_fields" class="form-control font-monospace @error('editable_fields') is-invalid @enderror" rows="10">{{ old('editable_fields', json_encode($componentLibrary->editable_fields, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
                        @error('editable_fields')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Define which fields are editable and their types</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top mb-4" style="top: 20px;">
                    <div class="card-header">
                        <h5 class="mb-0">Component Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $componentLibrary->sort_order) }}" min="0">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $componentLibrary->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">Active</label>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Component
                            </button>
                            <a href="{{ route('component-library.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                        <hr>

                        <div class="alert alert-info mb-0">
                            <small>
                                <strong>Usage:</strong> This component is used in {{ $componentLibrary->pageSections->count() }} page section(s).
                            </small>
                        </div>
                    </div>
                </div>

                @if($componentLibrary->preview_image)
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Preview Image</h6>
                        </div>
                        <div class="card-body p-0">
                            <img src="{{ asset($componentLibrary->preview_image) }}" alt="Preview" class="img-fluid">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function formatJSON(fieldId) {
    const textarea = document.getElementById(fieldId);
    try {
        const json = JSON.parse(textarea.value);
        textarea.value = JSON.stringify(json, null, 2);
        textarea.classList.remove('is-invalid');
    } catch (e) {
        alert('Invalid JSON: ' + e.message);
        textarea.classList.add('is-invalid');
    }
}

// Validate JSON on change
document.getElementById('default_settings').addEventListener('change', function() {
    try {
        JSON.parse(this.value);
        this.classList.remove('is-invalid');
    } catch (e) {
        this.classList.add('is-invalid');
    }
});

document.getElementById('editable_fields').addEventListener('change', function() {
    try {
        JSON.parse(this.value);
        this.classList.remove('is-invalid');
    } catch (e) {
        this.classList.add('is-invalid');
    }
});
</script>
@endpush
@endsection