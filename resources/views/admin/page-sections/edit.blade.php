@extends('admin.layouts.app')

@section('title', 'Edit Section')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit Section: {{ $pageSection->component->name }}</h1>
            <p class="text-muted mb-0">Page: {{ ucwords(str_replace('-', ' ', $pageSection->page_slug)) }}</p>
        </div>
        <a href="{{ route('admin.page-sections.index', ['page_slug' => $pageSection->page_slug]) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Sections
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Content Editor -->
        <div class="col-lg-8">
            <form action="{{ route('admin.page-sections.update', $pageSection) }}" method="POST" id="sectionForm">
                @csrf
                @method('PUT')

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-edit"></i> Section Content</h5>
                    </div>
                    <div class="card-body">
                        <!-- Component Info -->
                        <div class="alert alert-info">
                            <strong>Component:</strong> {{ $pageSection->component->name }}<br>
                            <strong>Path:</strong> <code>{{ $pageSection->component->component_path }}</code>
                        </div>

                        <!-- Editable Fields from Component Definition -->
                        @if(!empty($pageSection->component->editable_fields))
                            <h6 class="mb-3">Component Fields:</h6>
                            @foreach($pageSection->component->editable_fields as $fieldName => $fieldConfig)
                                <div class="mb-3">
                                    <label for="field_{{ $fieldName }}" class="form-label">
                                        {{ $fieldConfig['label'] ?? ucwords(str_replace('_', ' ', $fieldName)) }}
                                        @if(!empty($fieldConfig['help']))
                                            <small class="text-muted">({{ $fieldConfig['help'] }})</small>
                                        @endif
                                    </label>

                                    @php
                                        $fieldType = $fieldConfig['type'] ?? 'text';
                                        $currentValue = $pageSection->content[$fieldName] ?? ($pageSection->component->default_settings[$fieldName] ?? '');
                                    @endphp

                                    @if($fieldType === 'textarea')
                                        <textarea name="content[{{ $fieldName }}]"
                                                  id="field_{{ $fieldName }}"
                                                  class="form-control"
                                                  rows="3">{{ $currentValue }}</textarea>
                                    @elseif($fieldType === 'toggle' || $fieldType === 'checkbox')
                                        <div class="form-check form-switch">
                                            <input type="checkbox"
                                                   name="content[{{ $fieldName }}]"
                                                   id="field_{{ $fieldName }}"
                                                   class="form-check-input"
                                                   value="1"
                                                   {{ $currentValue ? 'checked' : '' }}>
                                        </div>
                                    @elseif($fieldType === 'color')
                                        <input type="color"
                                               name="content[{{ $fieldName }}]"
                                               id="field_{{ $fieldName }}"
                                               class="form-control form-control-color"
                                               value="{{ $currentValue }}">
                                    @elseif($fieldType === 'number')
                                        <input type="number"
                                               name="content[{{ $fieldName }}]"
                                               id="field_{{ $fieldName }}"
                                               class="form-control"
                                               value="{{ $currentValue }}">
                                    @else
                                        <input type="text"
                                               name="content[{{ $fieldName }}]"
                                               id="field_{{ $fieldName }}"
                                               class="form-control"
                                               value="{{ $currentValue }}">
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No editable fields defined for this component. You can edit the component definition to add fields.
                            </div>
                        @endif

                        <!-- JSON Editor for Advanced Users -->
                        <div class="mt-4">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#jsonEditor">
                                <i class="fas fa-code"></i> Advanced: Edit as JSON
                            </button>

                            <div class="collapse mt-3" id="jsonEditor">
                                <label for="content_json" class="form-label">Content (JSON)</label>
                                <textarea name="content_json" id="content_json" class="form-control font-monospace" rows="10">{{ json_encode($pageSection->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</textarea>
                                <small class="text-muted">Advanced users can edit the JSON directly. This will override the fields above.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cog"></i> Section Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_visible" id="is_visible" class="form-check-input" value="1" {{ $pageSection->is_visible ? 'checked' : '' }}>
                            <label for="is_visible" class="form-check-label">Section Visible</label>
                        </div>

                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ $pageSection->sort_order }}" readonly>
                            <small class="text-muted">Sort order is managed via drag-and-drop on the main page</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.page-sections.index', ['page_slug' => $pageSection->page_slug]) }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Styling Panel -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-palette"></i> Section Styling</h5>
                </div>
                <div class="card-body">
                    <form id="stylingForm">
                        <h6 class="mb-3">Colors</h6>
                        <div class="mb-3">
                            <label for="bg_color" class="form-label">Background Color</label>
                            <input type="color" id="bg_color" class="form-control form-control-color" value="{{ $pageSection->style->colors['background'] ?? '#ffffff' }}">
                        </div>

                        <div class="mb-3">
                            <label for="text_color" class="form-label">Text Color</label>
                            <input type="color" id="text_color" class="form-control form-control-color" value="{{ $pageSection->style->colors['text'] ?? '#000000' }}">
                        </div>

                        <hr>

                        <h6 class="mb-3">Spacing</h6>
                        <div class="mb-3">
                            <label for="padding_top" class="form-label">Padding Top (px)</label>
                            <input type="number" id="padding_top" class="form-control" value="{{ $pageSection->style->spacing['padding_top'] ?? 60 }}">
                        </div>

                        <div class="mb-3">
                            <label for="padding_bottom" class="form-label">Padding Bottom (px)</label>
                            <input type="number" id="padding_bottom" class="form-control" value="{{ $pageSection->style->spacing['padding_bottom'] ?? 60 }}">
                        </div>

                        <hr>

                        <h6 class="mb-3">Background</h6>
                        <div class="mb-3">
                            <label for="background_type" class="form-label">Background Type</label>
                            <select id="background_type" class="form-select">
                                <option value="solid" {{ ($pageSection->style->background_type ?? 'solid') === 'solid' ? 'selected' : '' }}>Solid Color</option>
                                <option value="gradient" {{ ($pageSection->style->background_type ?? 'solid') === 'gradient' ? 'selected' : '' }}>Gradient</option>
                                <option value="image" {{ ($pageSection->style->background_type ?? 'solid') === 'image' ? 'selected' : '' }}>Image</option>
                            </select>
                        </div>

                        <div class="mb-3" id="background_image_field" style="display: {{ ($pageSection->style->background_type ?? 'solid') === 'image' ? 'block' : 'none' }};">
                            <label for="background_image" class="form-label">Background Image URL</label>
                            <input type="text" id="background_image" class="form-control" value="{{ $pageSection->style->background_image ?? '' }}">
                        </div>

                        <button type="button" class="btn btn-success w-100" id="saveStyleBtn">
                            <i class="fas fa-save"></i> Save Styling
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sectionId = {{ $pageSection->id }};

    // Show/hide background image field
    document.getElementById('background_type').addEventListener('change', function() {
        const imageField = document.getElementById('background_image_field');
        imageField.style.display = this.value === 'image' ? 'block' : 'none';
    });

    // Save styling
    document.getElementById('saveStyleBtn').addEventListener('click', function() {
        const styling = {
            colors: {
                background: document.getElementById('bg_color').value,
                text: document.getElementById('text_color').value
            },
            spacing: {
                padding_top: document.getElementById('padding_top').value + 'px',
                padding_bottom: document.getElementById('padding_bottom').value + 'px'
            },
            background_type: document.getElementById('background_type').value,
            background_image: document.getElementById('background_image').value
        };

        fetch(`/admin/page-sections/${sectionId}/style`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(styling)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Styling saved successfully!');
            }
        });
    });

    // Handle JSON editor
    document.getElementById('content_json').addEventListener('change', function() {
        try {
            JSON.parse(this.value);
            this.classList.remove('is-invalid');
        } catch (e) {
            this.classList.add('is-invalid');
        }
    });
});
</script>
@endpush
@endsection