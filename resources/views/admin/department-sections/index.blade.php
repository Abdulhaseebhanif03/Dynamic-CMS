@extends('admin.layouts.app')

@section('title', 'Department Sections Editor')

@section('styles')
<style>
    .sections-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding: 20px;
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
    }

    .sections-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .sections-info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .sections-info h3 {
        margin: 0 0 5px 0;
        font-size: 18px;
        color: var(--text-dark);
    }

    .sections-info p {
        margin: 0;
        color: var(--text-light);
        font-size: 13px;
    }

    .sections-container {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 25px;
    }

    .sections-list {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        overflow: hidden;
    }

    .list-header {
        padding: 15px 20px;
        background: var(--light-bg);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .list-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .section-items {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .section-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .section-item:hover {
        background: var(--light-bg);
    }

    .section-item.active {
        background: rgba(var(--primary-rgb), 0.08);
        border-left: 3px solid var(--primary-color);
    }

    .section-item.hidden-section {
        opacity: 0.5;
    }

    .section-item:last-child {
        border-bottom: none;
    }

    .drag-handle {
        font-size: 16px;
        color: var(--text-light);
        margin-right: 15px;
        cursor: grab;
    }

    .section-icon {
        width: 40px;
        height: 40px;
        background: var(--light-bg);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--primary-color);
        font-size: 16px;
    }

    .section-info {
        flex: 1;
    }

    .section-name {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 3px;
        font-size: 14px;
    }

    .section-type {
        font-size: 12px;
        color: var(--text-light);
    }

    .section-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .visibility-toggle {
        position: relative;
        width: 44px;
        height: 24px;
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
        border-radius: 24px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background-color: var(--success-color);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(20px);
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid var(--border-light);
        background: var(--white);
        color: var(--text-light);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-icon:hover {
        background: var(--light-bg);
        color: var(--text-dark);
    }

    .btn-icon.btn-danger:hover {
        background: #fee;
        color: var(--danger-color);
        border-color: var(--danger-color);
    }

    /* Editor Panel */
    .editor-panel {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        position: sticky;
        top: 20px;
    }

    .editor-header {
        padding: 15px 20px;
        background: var(--light-bg);
        border-bottom: 2px solid var(--border-light);
    }

    .editor-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .editor-body {
        padding: 20px;
        max-height: calc(100vh - 250px);
        overflow-y: auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .form-group label small {
        font-weight: normal;
        color: var(--text-light);
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border-light);
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .color-input-group {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .color-input-group input[type="color"] {
        width: 40px;
        height: 40px;
        padding: 2px;
        border: 1px solid var(--border-light);
        border-radius: 6px;
        cursor: pointer;
    }

    .color-input-group input[type="text"] {
        flex: 1;
    }

    .style-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .editor-actions {
        padding: 15px 20px;
        border-top: 2px solid var(--border-light);
        display: flex;
        gap: 10px;
    }

    .no-selection {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }

    .no-selection i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.3;
    }

    .no-selection h4 {
        margin: 0 0 10px 0;
        color: var(--text-dark);
    }

    .no-selection p {
        margin: 0;
        font-size: 13px;
    }

    /* Add Section Modal */
    .section-types-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        padding: 20px;
    }

    .section-type-card {
        padding: 20px;
        border: 2px solid var(--border-light);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    .section-type-card:hover {
        border-color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.05);
    }

    .section-type-card i {
        font-size: 28px;
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .section-type-card h5 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .section-type-card p {
        margin: 0;
        font-size: 12px;
        color: var(--text-light);
    }

    /* Stats Editor */
    .stats-list {
        border: 1px solid var(--border-light);
        border-radius: 8px;
        overflow: hidden;
    }

    .stat-item {
        display: flex;
        gap: 10px;
        padding: 12px;
        border-bottom: 1px solid var(--border-light);
        align-items: center;
    }

    .stat-item:last-child {
        border-bottom: none;
    }

    .stat-item input {
        flex: 1;
        padding: 8px;
        border: 1px solid var(--border-light);
        border-radius: 4px;
        font-size: 13px;
    }

    .stat-item .btn-icon {
        width: 28px;
        height: 28px;
    }

    .add-stat-btn {
        width: 100%;
        padding: 10px;
        border: 2px dashed var(--border-light);
        background: transparent;
        color: var(--text-light);
        cursor: pointer;
        border-radius: 0 0 8px 8px;
        transition: all 0.2s ease;
    }

    .add-stat-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    /* Mapping Info */
    .mapping-info {
        background: #f0f7ff;
        border: 1px solid #cce5ff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .mapping-info h5 {
        margin: 0 0 10px 0;
        font-size: 13px;
        color: #004085;
    }

    .mapping-info p {
        margin: 0;
        font-size: 12px;
        color: #004085;
    }

    .mapping-tag {
        display: inline-block;
        padding: 2px 8px;
        background: #004085;
        color: white;
        border-radius: 4px;
        font-size: 11px;
        font-family: monospace;
        margin: 2px;
    }
</style>
@endsection

@section('content')
<div class="admin-content-header">
    <div class="header-left">
        <h1><i class="fas fa-layer-group"></i> Department Sections Editor</h1>
        <p>Configure global sections for all department pages</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Departments
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
            <i class="fas fa-plus"></i> Add Section
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="admin-content-body">
    <div class="sections-header">
        <div class="sections-info">
            <div class="sections-info-icon">
                <i class="fas fa-university"></i>
            </div>
            <div>
                <h3>Global Department Layout</h3>
                <p>These sections apply to all department pages. Data maps from API (H1-H6 fields).</p>
            </div>
        </div>
        <div>
            <span class="badge bg-primary">{{ count($sections) }} Sections</span>
            <span class="badge bg-success">{{ count(array_filter($sections, fn($s) => $s['visible'] ?? true)) }} Active</span>
        </div>
    </div>

    <div class="sections-container">
        <!-- Sections List -->
        <div class="sections-list">
            <div class="list-header">
                <h3><i class="fas fa-list"></i> Sections (Drag to Reorder)</h3>
                <small style="color: var(--text-light);">Click to edit</small>
            </div>

            <ul class="section-items" id="sectionsList">
                @foreach($sections as $section)
                <li class="section-item {{ !($section['visible'] ?? true) ? 'hidden-section' : '' }}"
                    data-section-id="{{ $section['id'] }}"
                    data-section-type="{{ $section['type'] }}">
                    <span class="drag-handle">
                        <i class="fas fa-grip-vertical"></i>
                    </span>

                    <div class="section-icon">
                        @php
                            $icons = [
                                'department-hero' => 'fas fa-image',
                                'department-about' => 'fas fa-info-circle',
                                'department-features' => 'fas fa-th-large',
                                'department-programs' => 'fas fa-graduation-cap',
                                'department-stats' => 'fas fa-chart-bar',
                                'department-cta' => 'fas fa-bullhorn',
                                'department-testimonials' => 'fas fa-quote-right',
                                'department-gallery' => 'fas fa-images'
                            ];
                        @endphp
                        <i class="{{ $icons[$section['type']] ?? 'fas fa-puzzle-piece' }}"></i>
                    </div>

                    <div class="section-info">
                        <div class="section-name">
                            {{ ucwords(str_replace(['department-', '-'], ['', ' '], $section['type'])) }}
                        </div>
                        <div class="section-type">
                            @if(!empty($section['mapping']))
                                Maps: {{ implode(', ', array_values(array_filter($section['mapping'], fn($v) => is_string($v)))) }}
                            @else
                                Static content
                            @endif
                        </div>
                    </div>

                    <div class="section-actions">
                        <label class="visibility-toggle" onclick="event.stopPropagation()">
                            <input type="checkbox"
                                   class="visibility-checkbox"
                                   data-section-id="{{ $section['id'] }}"
                                   {{ ($section['visible'] ?? true) ? 'checked' : '' }}
                                   onchange="toggleSectionVisibility('{{ $section['id'] }}', this.checked)">
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn-icon btn-danger" onclick="event.stopPropagation(); deleteSection('{{ $section['id'] }}')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Editor Panel -->
        <div class="editor-panel">
            <div class="editor-header">
                <h3><i class="fas fa-edit"></i> Section Editor</h3>
            </div>

            <div id="editorContent">
                <div class="no-selection">
                    <i class="fas fa-mouse-pointer"></i>
                    <h4>Select a Section</h4>
                    <p>Click on a section from the list to edit its settings</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="section-types-grid">
                    @foreach($sectionTypes as $type => $config)
                    <div class="section-type-card" onclick="addSection('{{ $type }}')">
                        <i class="{{ $config['icon'] ?? 'fas fa-puzzle-piece' }}"></i>
                        <h5>{{ $config['name'] }}</h5>
                        <p>{{ $config['description'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let currentSectionId = null;
const sectionsData = @json($sections);

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Sortable
    const sectionsList = document.getElementById('sectionsList');
    if (sectionsList) {
        new Sortable(sectionsList, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                updateSectionOrder();
            }
        });
    }

    // Click handlers for section items
    document.querySelectorAll('.section-item').forEach(item => {
        item.addEventListener('click', function(e) {
            if (e.target.closest('.section-actions')) return;
            selectSection(this.dataset.sectionId);
        });
    });
});

function selectSection(sectionId) {
    currentSectionId = sectionId;

    // Update active state
    document.querySelectorAll('.section-item').forEach(item => {
        item.classList.remove('active');
        if (item.dataset.sectionId === sectionId) {
            item.classList.add('active');
        }
    });

    // Find section data
    const section = sectionsData.find(s => s.id === sectionId);
    if (!section) return;

    // Render editor
    renderEditor(section);
}

function renderEditor(section) {
    const editorContent = document.getElementById('editorContent');
    const type = section.type;

    let html = `
        <div class="editor-body">
            <div class="mapping-info">
                <h5><i class="fas fa-link"></i> Data Mapping</h5>
                <p>This section maps to department data fields:</p>
                <div style="margin-top: 8px;">
    `;

    if (section.mapping && Object.keys(section.mapping).length > 0) {
        for (const [key, value] of Object.entries(section.mapping)) {
            if (typeof value === 'string') {
                html += `<span class="mapping-tag">${key} → ${value}</span>`;
            }
        }
    } else {
        html += `<span class="mapping-tag">Static Content</span>`;
    }

    html += `
                </div>
            </div>
    `;

    // Section-specific editors
    switch(type) {
        case 'department-hero':
            html += renderHeroEditor(section);
            break;
        case 'department-about':
            html += renderAboutEditor(section);
            break;
        case 'department-features':
            html += renderFeaturesEditor(section);
            break;
        case 'department-programs':
            html += renderProgramsEditor(section);
            break;
        case 'department-stats':
            html += renderStatsEditor(section);
            break;
        case 'department-cta':
            html += renderCtaEditor(section);
            break;
        default:
            html += renderGenericEditor(section);
    }

    // Style editor (common)
    html += renderStyleEditor(section);

    html += `</div>
        <div class="editor-actions">
            <button type="button" class="btn btn-primary flex-grow-1" onclick="saveSection()">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    `;

    editorContent.innerHTML = html;
}

function renderHeroEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Background Image</label>
            <input type="text" class="form-control" id="data_background_image" value="${data.background_image || ''}">
        </div>
        <div class="form-group">
            <label>Show Breadcrumb</label>
            <select class="form-control" id="data_show_breadcrumb">
                <option value="true" ${data.show_breadcrumb ? 'selected' : ''}>Yes</option>
                <option value="false" ${!data.show_breadcrumb ? 'selected' : ''}>No</option>
            </select>
        </div>
        <div class="form-group">
            <label>Show Decorative Shapes</label>
            <select class="form-control" id="data_show_shapes">
                <option value="true" ${data.show_shapes ? 'selected' : ''}>Yes</option>
                <option value="false" ${!data.show_shapes ? 'selected' : ''}>No</option>
            </select>
        </div>
    `;
}

function renderAboutEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Subtitle</label>
            <input type="text" class="form-control" id="data_subtitle" value="${data.subtitle || ''}">
        </div>
        <div class="form-group">
            <label>Main Image</label>
            <input type="text" class="form-control" id="data_image" value="${data.image || ''}">
        </div>
        <div class="form-group">
            <label>Show Video Button</label>
            <select class="form-control" id="data_show_video">
                <option value="true" ${data.show_video ? 'selected' : ''}>Yes</option>
                <option value="false" ${!data.show_video ? 'selected' : ''}>No</option>
            </select>
        </div>
        <div class="form-group">
            <label>Video URL</label>
            <input type="text" class="form-control" id="data_video_url" value="${data.video_url || ''}">
        </div>
    `;
}

function renderFeaturesEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Subtitle</label>
            <input type="text" class="form-control" id="data_subtitle" value="${data.subtitle || ''}">
        </div>
        <div class="form-group">
            <label>Layout</label>
            <select class="form-control" id="data_layout">
                <option value="grid" ${data.layout === 'grid' ? 'selected' : ''}>Grid</option>
                <option value="list" ${data.layout === 'list' ? 'selected' : ''}>List</option>
                <option value="cards" ${data.layout === 'cards' ? 'selected' : ''}>Cards</option>
            </select>
        </div>
        <div class="form-group">
            <label>Columns</label>
            <select class="form-control" id="data_columns">
                <option value="2" ${data.columns == 2 ? 'selected' : ''}>2 Columns</option>
                <option value="3" ${data.columns == 3 ? 'selected' : ''}>3 Columns</option>
                <option value="4" ${data.columns == 4 ? 'selected' : ''}>4 Columns</option>
            </select>
        </div>
        <div class="form-group">
            <label>Icon Style</label>
            <select class="form-control" id="data_icon_style">
                <option value="numbered" ${data.icon_style === 'numbered' ? 'selected' : ''}>Numbered</option>
                <option value="icons" ${data.icon_style === 'icons' ? 'selected' : ''}>FontAwesome Icons</option>
                <option value="none" ${data.icon_style === 'none' ? 'selected' : ''}>None</option>
            </select>
        </div>
    `;
}

function renderProgramsEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Subtitle</label>
            <input type="text" class="form-control" id="data_subtitle" value="${data.subtitle || ''}">
        </div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" class="form-control" id="data_title" value="${data.title || ''}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" id="data_description">${data.description || ''}</textarea>
        </div>
        <div class="form-group">
            <label>Layout</label>
            <select class="form-control" id="data_layout">
                <option value="carousel" ${data.layout === 'carousel' ? 'selected' : ''}>Carousel</option>
                <option value="grid" ${data.layout === 'grid' ? 'selected' : ''}>Grid</option>
            </select>
        </div>
        <div class="form-group">
            <label>Items Per Row</label>
            <select class="form-control" id="data_items_per_row">
                <option value="2" ${data.items_per_row == 2 ? 'selected' : ''}>2</option>
                <option value="3" ${data.items_per_row == 3 ? 'selected' : ''}>3</option>
                <option value="4" ${data.items_per_row == 4 ? 'selected' : ''}>4</option>
            </select>
        </div>
    `;
}

function renderStatsEditor(section) {
    const data = section.data || {};
    const stats = data.stats || [];

    let statsHtml = '';
    stats.forEach((stat, index) => {
        statsHtml += `
            <div class="stat-item" data-stat-index="${index}">
                <input type="text" placeholder="Value" value="${stat.value || ''}" class="stat-value">
                <input type="text" placeholder="Label" value="${stat.label || ''}" class="stat-label">
                <input type="text" placeholder="Icon" value="${stat.icon || ''}" class="stat-icon" style="width: 100px;">
                <button class="btn-icon btn-danger" onclick="removeStat(${index})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
    });

    return `
        <div class="form-group">
            <label>Section Title</label>
            <input type="text" class="form-control" id="data_title" value="${data.title || ''}">
        </div>
        <div class="form-group">
            <label>Layout</label>
            <select class="form-control" id="data_layout">
                <option value="horizontal" ${data.layout === 'horizontal' ? 'selected' : ''}>Horizontal</option>
                <option value="grid" ${data.layout === 'grid' ? 'selected' : ''}>Grid</option>
            </select>
        </div>
        <div class="form-group">
            <label>Statistics</label>
            <div class="stats-list" id="statsList">
                ${statsHtml}
            </div>
            <button type="button" class="add-stat-btn" onclick="addStat()">
                <i class="fas fa-plus"></i> Add Statistic
            </button>
        </div>
    `;
}

function renderCtaEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Title</label>
            <input type="text" class="form-control" id="data_title" value="${data.title || ''}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" id="data_description">${data.description || ''}</textarea>
        </div>
        <div class="form-group">
            <label>Background Image</label>
            <input type="text" class="form-control" id="data_background_image" value="${data.background_image || ''}">
        </div>
        <div class="form-group">
            <label>Primary Button Text</label>
            <input type="text" class="form-control" id="data_btn_text" value="${data.buttons?.[0]?.label || ''}">
        </div>
        <div class="form-group">
            <label>Primary Button URL</label>
            <input type="text" class="form-control" id="data_btn_url" value="${data.buttons?.[0]?.url || ''}">
        </div>
    `;
}

function renderGenericEditor(section) {
    const data = section.data || {};
    return `
        <div class="form-group">
            <label>Section Data (JSON)</label>
            <textarea class="form-control" id="data_json" rows="10">${JSON.stringify(data, null, 2)}</textarea>
        </div>
    `;
}

function renderStyleEditor(section) {
    const styles = section.styles || {};
    return `
        <hr style="margin: 25px 0; border-color: var(--border-light);">
        <h5 style="margin-bottom: 15px; color: var(--text-dark);"><i class="fas fa-palette"></i> Styles</h5>
        <div class="style-grid">
            <div class="form-group">
                <label>Background Color</label>
                <div class="color-input-group">
                    <input type="color" id="styles_bg_color_picker" value="${styles.background_color || '#ffffff'}"
                           onchange="document.getElementById('styles_background_color').value = this.value">
                    <input type="text" class="form-control" id="styles_background_color" value="${styles.background_color || ''}">
                </div>
            </div>
            <div class="form-group">
                <label>Text Color</label>
                <div class="color-input-group">
                    <input type="color" id="styles_text_color_picker" value="${styles.text_color || '#000000'}"
                           onchange="document.getElementById('styles_text_color').value = this.value">
                    <input type="text" class="form-control" id="styles_text_color" value="${styles.text_color || ''}">
                </div>
            </div>
            <div class="form-group">
                <label>Padding Top (px)</label>
                <input type="number" class="form-control" id="styles_padding_top" value="${styles.padding_top || '80'}">
            </div>
            <div class="form-group">
                <label>Padding Bottom (px)</label>
                <input type="number" class="form-control" id="styles_padding_bottom" value="${styles.padding_bottom || '80'}">
            </div>
        </div>
    `;
}

function addStat() {
    const statsList = document.getElementById('statsList');
    const index = statsList.querySelectorAll('.stat-item').length;
    const html = `
        <div class="stat-item" data-stat-index="${index}">
            <input type="text" placeholder="Value" class="stat-value">
            <input type="text" placeholder="Label" class="stat-label">
            <input type="text" placeholder="Icon" class="stat-icon" style="width: 100px;" value="fas fa-star">
            <button class="btn-icon btn-danger" onclick="removeStat(${index})">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    statsList.insertAdjacentHTML('beforeend', html);
}

function removeStat(index) {
    const item = document.querySelector(`.stat-item[data-stat-index="${index}"]`);
    if (item) item.remove();
}

function collectFormData() {
    const section = sectionsData.find(s => s.id === currentSectionId);
    if (!section) return null;

    const data = {};
    const styles = {};

    // Collect data fields
    document.querySelectorAll('[id^="data_"]').forEach(el => {
        const key = el.id.replace('data_', '');
        if (key === 'json') {
            try {
                Object.assign(data, JSON.parse(el.value));
            } catch(e) {}
        } else {
            let value = el.value;
            if (value === 'true') value = true;
            if (value === 'false') value = false;
            data[key] = value;
        }
    });

    // Collect stats if present
    const statItems = document.querySelectorAll('.stat-item');
    if (statItems.length > 0) {
        data.stats = [];
        statItems.forEach(item => {
            data.stats.push({
                value: item.querySelector('.stat-value')?.value || '',
                label: item.querySelector('.stat-label')?.value || '',
                icon: item.querySelector('.stat-icon')?.value || 'fas fa-star'
            });
        });
    }

    // Collect CTA buttons if present
    if (document.getElementById('data_btn_text')) {
        data.buttons = [{
            label: document.getElementById('data_btn_text')?.value || '',
            url: document.getElementById('data_btn_url')?.value || '',
            style: 'primary'
        }];
    }

    // Collect style fields
    document.querySelectorAll('[id^="styles_"]').forEach(el => {
        if (el.id.includes('picker')) return;
        const key = el.id.replace('styles_', '');
        styles[key] = el.value || null;
    });

    return { data, styles };
}

function saveSection() {
    if (!currentSectionId) return;

    const formData = collectFormData();
    if (!formData) return;

    fetch(`{{ url('admin/department-sections') }}/${currentSectionId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Section saved successfully!', 'success');
            // Update local data
            const sectionIndex = sectionsData.findIndex(s => s.id === currentSectionId);
            if (sectionIndex !== -1) {
                sectionsData[sectionIndex].data = { ...sectionsData[sectionIndex].data, ...formData.data };
                sectionsData[sectionIndex].styles = { ...sectionsData[sectionIndex].styles, ...formData.styles };
            }
        } else {
            showNotification(data.message || 'Failed to save', 'error');
        }
    })
    .catch(error => {
        showNotification('Error: ' + error.message, 'error');
    });
}

function toggleSectionVisibility(sectionId, visible) {
    fetch(`{{ url('admin/department-sections') }}/${sectionId}/visibility`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ visible })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const item = document.querySelector(`[data-section-id="${sectionId}"]`);
            if (visible) {
                item.classList.remove('hidden-section');
            } else {
                item.classList.add('hidden-section');
            }
            // Update local data
            const section = sectionsData.find(s => s.id === sectionId);
            if (section) section.visible = visible;
        }
    });
}

function updateSectionOrder() {
    const items = document.querySelectorAll('.section-item');
    const order = Array.from(items).map(item => item.dataset.sectionId);

    fetch('{{ route("admin.department-sections.reorder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ order })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Order updated!', 'success');
        }
    });
}

function addSection(type) {
    fetch('{{ route("admin.department-sections.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showNotification(data.message || 'Failed to add section', 'error');
        }
    });
}

function deleteSection(sectionId) {
    if (!confirm('Are you sure you want to delete this section?')) return;

    fetch(`{{ url('admin/department-sections') }}/${sectionId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showNotification(data.message || 'Failed to delete', 'error');
        }
    });
}

function showNotification(message, type = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type === 'success' ? 'success' : 'danger'}`;
    alert.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> ${message}`;
    alert.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:250px;';
    document.body.appendChild(alert);
    setTimeout(() => alert.remove(), 3000);
}
</script>
@endsection
