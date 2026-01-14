@extends('admin.layouts.app')

@section('title', 'Add Component')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Add New Component</h1>
            <p class="text-muted mb-0">Create a reusable component for the library</p>
        </div>
        <a href="{{ route('component-library.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Library
        </a>
    </div>

    <form action="{{ route('component-library.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Component Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Component Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Example: Featured Programs, Hero Section, Testimonials</small>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                <option value="sections" {{ old('category') === 'sections' ? 'selected' : '' }}>Sections</option>
                                <option value="hero" {{ old('category') === 'hero' ? 'selected' : '' }}>Hero</option>
                                <option value="about" {{ old('category') === 'about' ? 'selected' : '' }}>About</option>
                                <option value="features" {{ old('category') === 'features' ? 'selected' : '' }}>Features</option>
                                <option value="testimonials" {{ old('category') === 'testimonials' ? 'selected' : '' }}>Testimonials</option>
                                <option value="cta" {{ old('category') === 'cta' ? 'selected' : '' }}>Call to Action</option>
                                <option value="contact" {{ old('category') === 'contact' ? 'selected' : '' }}>Contact</option>
                                <option value="gallery" {{ old('category') === 'gallery' ? 'selected' : '' }}>Gallery</option>
                                <option value="team" {{ old('category') === 'team' ? 'selected' : '' }}>Team</option>
                                <option value="blog" {{ old('category') === 'blog' ? 'selected' : '' }}>Blog</option>
                                <option value="widgets" {{ old('category') === 'widgets' ? 'selected' : '' }}>Widgets</option>
                                <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="component_path" class="form-label">Component Path <span class="text-danger">*</span></label>
                            <input type="text" name="component_path" id="component_path" class="form-control @error('component_path') is-invalid @enderror" value="{{ old('component_path') }}" required>
                            @error('component_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Blade view path without .blade.php (e.g., partials.page-builder.hero-v1)</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="preview_image" class="form-label">Preview Image URL</label>
                            <input type="text" name="preview_image" id="preview_image" class="form-control @error('preview_image') is-invalid @enderror" value="{{ old('preview_image') }}">
                            @error('preview_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optional: Path to preview image (e.g., assets/img/admin/sections/hero.png)</small>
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
                        <textarea name="default_settings" id="default_settings" class="form-control font-monospace @error('default_settings') is-invalid @enderror" rows="10">{{ old('default_settings', '{}') }}</textarea>
                        @error('default_settings')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Default values for component fields in JSON format</small>

                        <div class="mt-3">
                            <p class="mb-2"><strong>Example:</strong></p>
                            <pre class="bg-light p-3 rounded"><code>{
  "title": "Section Title",
  "subtitle": "Section Subtitle",
  "description": "Add your content here",
  "button_text": "Learn More",
  "button_link": "#"
}</code></pre>
                        </div>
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
                        <textarea name="editable_fields" id="editable_fields" class="form-control font-monospace @error('editable_fields') is-invalid @enderror" rows="10">{{ old('editable_fields', '{}') }}</textarea>
                        @error('editable_fields')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Define which fields are editable and their types</small>

                        <div class="mt-3">
                            <p class="mb-2"><strong>Example:</strong></p>
                            <pre class="bg-light p-3 rounded"><code>{
  "title": {
    "type": "text",
    "label": "Section Title",
    "help": "Main heading for this section"
  },
  "subtitle": {
    "type": "text",
    "label": "Subtitle"
  },
  "description": {
    "type": "textarea",
    "label": "Description"
  },
  "show_button": {
    "type": "toggle",
    "label": "Show Button"
  }
}</code></pre>
                            <p class="mb-2 mt-3"><strong>Available field types:</strong></p>
                            <ul class="small">
                                <li><code>text</code> - Single line text input</li>
                                <li><code>textarea</code> - Multi-line text input</li>
                                <li><code>richtext</code> - Rich text editor</li>
                                <li><code>toggle</code> / <code>checkbox</code> - On/off switch</li>
                                <li><code>number</code> - Numeric input</li>
                                <li><code>color</code> - Color picker</li>
                                <li><code>image</code> - Image uploader</li>
                                <li><code>select</code> - Dropdown selection</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header">
                        <h5 class="mb-0">Component Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">Active</label>
                            <small class="d-block text-muted">Only active components appear in the library</small>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Component
                            </button>
                            <a href="{{ route('component-library.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                        <hr>

                        <h6 class="mb-2">Tips:</h6>
                        <ul class="small text-muted mb-0">
                            <li>The component path should point to an existing Blade file</li>
                            <li>Use JSON format for settings and fields</li>
                            <li>Test your component after creation</li>
                            <li>You can always edit these settings later</li>
                        </ul>
                    </div>
                </div>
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

// Auto-generate slug from name
document.getElementById('name').addEventListener('blur', function() {
    const componentPath = document.getElementById('component_path');
    if (!componentPath.value) {
        const slug = this.value.toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)/g, '');
        componentPath.value = 'partials.page-builder.' + slug;
    }
});
</script>
@endpush
@endsection