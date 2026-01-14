@extends('admin.layouts.app')

@section('title', 'Academic Program Sections Editor')

@section('styles')
<style>
    .program-selector {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
        padding: 20px;
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
    }

    .selector-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-size: 13px;
    }

    .selector-group select {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid var(--border-light);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .selector-group select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.1);
    }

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
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-icon-edit {
        background: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
    }

    .btn-icon-edit:hover {
        background: var(--primary-color);
        color: white;
    }

    .btn-icon-delete {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }

    .btn-icon-delete:hover {
        background: #dc3545;
        color: white;
    }

    .editor-panel {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        overflow: hidden;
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

    .editor-content {
        padding: 20px;
        max-height: 500px;
        overflow-y: auto;
    }

    .editor-form-group {
        margin-bottom: 15px;
    }

    .editor-form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 13px;
        color: var(--text-dark);
    }

    .editor-form-group input,
    .editor-form-group textarea,
    .editor-form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid var(--border-light);
        border-radius: 8px;
        font-size: 14px;
    }

    .editor-form-group input:focus,
    .editor-form-group textarea:focus,
    .editor-form-group select:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    .editor-actions {
        padding: 15px 20px;
        border-top: 2px solid var(--border-light);
        display: flex;
        gap: 10px;
    }

    .btn-save {
        flex: 1;
        padding: 10px 20px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-save:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
    }

    .btn-cancel {
        padding: 10px 20px;
        background: var(--light-bg);
        color: var(--text-dark);
        border: 2px solid var(--border-light);
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-section-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .add-section-modal.show {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 600px;
        max-height: 80vh;
        overflow: hidden;
    }

    .modal-header {
        padding: 20px;
        border-bottom: 2px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: var(--text-light);
    }

    .modal-body {
        padding: 20px;
        max-height: 60vh;
        overflow-y: auto;
    }

    .section-type-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .section-type-card {
        padding: 20px;
        border: 2px solid var(--border-light);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .section-type-card:hover {
        border-color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.05);
    }

    .section-type-card.selected {
        border-color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.1);
    }

    .section-type-icon {
        width: 45px;
        height: 45px;
        background: var(--light-bg);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        color: var(--primary-color);
        font-size: 18px;
    }

    .section-type-name {
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--text-dark);
    }

    .section-type-desc {
        font-size: 12px;
        color: var(--text-light);
    }

    /* Category Tabs */
    .category-tab {
        padding: 10px 20px;
        border: 2px solid var(--border-light);
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-light);
        transition: all 0.2s ease;
    }

    .category-tab:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .category-tab.active {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    .program-data-preview {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .preview-header {
        padding: 15px 20px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
    }

    .preview-header h4 {
        margin: 0 0 5px 0;
        font-size: 16px;
    }

    .preview-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 13px;
    }

    .preview-body {
        padding: 20px;
    }

    .preview-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .preview-stat {
        text-align: center;
        padding: 15px;
        background: var(--light-bg);
        border-radius: 8px;
    }

    .preview-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 5px;
    }

    .preview-stat-label {
        font-size: 12px;
        color: var(--text-light);
    }

    .no-program-selected {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }

    .no-program-selected i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.3;
    }

    .no-program-selected h4 {
        margin: 0 0 10px 0;
        color: var(--text-dark);
    }

    .btn-template-actions {
        display: flex;
        gap: 10px;
    }

    .btn-outline {
        padding: 8px 16px;
        background: transparent;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-outline:hover {
        background: var(--primary-color);
        color: white;
    }

    .btn-outline-danger {
        border-color: #dc3545;
        color: #dc3545;
    }

    .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
    }

    .api-field-info {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 6px;
        padding: 10px;
        margin-top: 5px;
        font-size: 12px;
        color: #0369a1;
    }

    .api-field-info code {
        background: #e0f2fe;
        padding: 2px 6px;
        border-radius: 4px;
        font-family: monospace;
    }

    @media (max-width: 1200px) {
        .sections-container {
            grid-template-columns: 1fr;
        }

        .editor-panel {
            position: relative;
            top: 0;
        }
    }

    @media (max-width: 768px) {
        .program-selector {
            grid-template-columns: 1fr;
        }

        .preview-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">
    {{-- Program Selector --}}
    <div class="program-selector">
        <div class="selector-group">
            <label><i class="fas fa-university me-2"></i>Select Department</label>
            <select id="departmentSelect" onchange="loadPrograms()">
                <option value="">-- Select Department --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept['endpoint'] }}" {{ $selectedDepartment == $dept['endpoint'] ? 'selected' : '' }}>
                        {{ $dept['school_name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="selector-group">
            <label><i class="fas fa-graduation-cap me-2"></i>Select Program</label>
            <select id="programSelect" onchange="loadProgramData()" {{ empty($programs) ? 'disabled' : '' }}>
                <option value="">-- Select Program --</option>
                @foreach($programs as $prog)
                    <option value="{{ $prog['program_slug'] }}|{{ $prog['major_slug'] }}"
                            {{ ($selectedProgram == $prog['program_slug'] && $selectedMajor == $prog['major_slug']) ? 'selected' : '' }}>
                        {{ $prog['program_type'] }} - {{ $prog['major_name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="selector-group" style="display: flex; align-items: flex-end;">
            <a href="{{ route('admin.program-sections.index') }}" class="btn btn-outline" style="width: 100%;">
                <i class="fas fa-sync me-2"></i>Reset Selection
            </a>
        </div>
    </div>

    @if($programData)
    {{-- Program Data Preview --}}
    <div class="program-data-preview">
        <div class="preview-header">
            <h4>{{ $programData['H1'] ?? $programData['MajorName'] ?? 'Program' }}</h4>
            <p>{{ $programData['SchoolName'] ?? '' }} - {{ $programData['ProgramName'] ?? '' }}</p>
        </div>
        <div class="preview-body">
            <div class="preview-stats">
                <div class="preview-stat">
                    <div class="preview-stat-value">{{ $programData['overview']['courseDuration'] ?? 'N/A' }}</div>
                    <div class="preview-stat-label">Duration</div>
                </div>
                <div class="preview-stat">
                    <div class="preview-stat-value">{{ $programData['overview']['totalCourses'] ?? 'N/A' }}</div>
                    <div class="preview-stat-label">Courses</div>
                </div>
                <div class="preview-stat">
                    <div class="preview-stat-value">{{ $programData['overview']['totalCreditHours'] ?? 'N/A' }}</div>
                    <div class="preview-stat-label">Credit Hours</div>
                </div>
                <div class="preview-stat">
                    <div class="preview-stat-value">${{ isset($programData['tutionFee']['totalEstimatedFees']) ? number_format($programData['tutionFee']['totalEstimatedFees']) : 'N/A' }}</div>
                    <div class="preview-stat-label">Total Cost</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sections Editor Header --}}
    <div class="sections-header">
        <div class="sections-info">
            <div class="sections-info-icon">
                <i class="fas fa-puzzle-piece"></i>
            </div>
            <div>
                <h3>Page Sections</h3>
                <p>Drag to reorder, toggle visibility, and edit section content</p>
            </div>
        </div>
        <div class="btn-template-actions">
            <button class="btn-outline" onclick="openAddSectionModal()">
                <i class="fas fa-plus me-2"></i>Add Section
            </button>
            <button class="btn-outline" onclick="applyTemplateToAll()">
                <i class="fas fa-copy me-2"></i>Apply to All Programs
            </button>
            <button class="btn-outline-danger btn-outline" onclick="resetToDefault()">
                <i class="fas fa-undo me-2"></i>Reset to Default
            </button>
        </div>
    </div>

    {{-- Main Editor --}}
    <div class="sections-container">
        <div class="sections-list">
            <div class="list-header">
                <h3><i class="fas fa-layer-group me-2"></i>Active Sections ({{ count($sectionTemplate['sections'] ?? []) }})</h3>
                <span class="text-muted small">Drag to reorder</span>
            </div>
            <ul class="section-items" id="sectionList">
                @foreach($sectionTemplate['sections'] ?? [] as $section)
                <li class="section-item {{ ($section['visible'] ?? true) ? '' : 'hidden-section' }}"
                    data-section-id="{{ $section['id'] }}"
                    onclick="selectSection('{{ $section['id'] }}')">
                    <span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>
                    <div class="section-icon">
                        <i class="{{ $sectionTypes[$section['type']]['icon'] ?? 'fas fa-cube' }}"></i>
                    </div>
                    <div class="section-info">
                        <div class="section-name">{{ $section['name'] }}</div>
                        <div class="section-type">{{ $sectionTypes[$section['type']]['name'] ?? $section['type'] }}</div>
                    </div>
                    <div class="section-actions" onclick="event.stopPropagation();">
                        <label class="visibility-toggle">
                            <input type="checkbox" {{ ($section['visible'] ?? true) ? 'checked' : '' }}
                                   onchange="toggleVisibility('{{ $section['id'] }}')">
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn-icon btn-icon-edit" onclick="selectSection('{{ $section['id'] }}')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-icon-delete" onclick="deleteSection('{{ $section['id'] }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Editor Panel --}}
        <div class="editor-panel" id="editorPanel">
            <div class="editor-header">
                <h3><i class="fas fa-edit me-2"></i>Section Editor</h3>
            </div>
            <div class="editor-content" id="editorContent">
                <div class="no-program-selected">
                    <i class="fas fa-mouse-pointer"></i>
                    <h4>Select a Section</h4>
                    <p>Click on a section from the list to edit its content and settings.</p>
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- No Program Selected --}}
    <div class="sections-list">
        <div class="no-program-selected" style="padding: 80px 20px;">
            <i class="fas fa-graduation-cap"></i>
            <h4>Select a Program</h4>
            <p>Choose a department and program from the dropdowns above to start editing its page sections.</p>
            <p class="mt-3">
                <strong>Available Section Types:</strong><br>
                Hero, Overview, Curriculum, Tuition, Admissions, Sidebar, Custom Content
            </p>
        </div>
    </div>
    @endif
</div>

{{-- Add Section Modal --}}
<div class="add-section-modal" id="addSectionModal">
    <div class="modal-content" style="width: 800px; max-width: 95vw;">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle me-2"></i>Add New Section</h3>
            <button class="modal-close" onclick="closeAddSectionModal()">&times;</button>
        </div>
        <div class="modal-body">
            {{-- Category Tabs --}}
            <div class="section-category-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid var(--border-light); padding-bottom: 15px;">
                <button class="category-tab active" data-category="program" onclick="filterSectionCategory('program')">
                    <i class="fas fa-graduation-cap me-2"></i>Program Sections
                </button>
                <button class="category-tab" data-category="page-builder" onclick="filterSectionCategory('page-builder')">
                    <i class="fas fa-puzzle-piece me-2"></i>Page Builder Templates
                </button>
            </div>

            {{-- Program Sections --}}
            <div class="section-category" id="category-program">
                <h5 style="margin-bottom: 15px; color: var(--text-dark);"><i class="fas fa-graduation-cap me-2"></i>Program-Specific Sections</h5>
                <div class="section-type-grid">
                    @foreach($sectionTypes ?? [] as $type => $info)
                        @if(($info['category'] ?? 'program') === 'program')
                        <div class="section-type-card" data-type="{{ $type }}" data-category="program" onclick="selectSectionType('{{ $type }}')">
                            <div class="section-type-icon">
                                <i class="{{ $info['icon'] }}"></i>
                            </div>
                            <div class="section-type-name">{{ $info['name'] }}</div>
                            <div class="section-type-desc">{{ $info['description'] }}</div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Page Builder Templates --}}
            <div class="section-category" id="category-page-builder" style="display: none;">
                <h5 style="margin-bottom: 15px; color: var(--text-dark);"><i class="fas fa-puzzle-piece me-2"></i>Reusable Page Builder Templates</h5>
                <p style="font-size: 13px; color: var(--text-light); margin-bottom: 20px;">
                    These templates use the same styling and layout from your page builder. You can customize the content (images, text) after adding.
                </p>
                <div class="section-type-grid" style="grid-template-columns: repeat(3, 1fr);">
                    @foreach($sectionTypes ?? [] as $type => $info)
                        @if(($info['category'] ?? 'program') === 'page-builder')
                        <div class="section-type-card" data-type="{{ $type }}" data-category="page-builder" onclick="selectSectionType('{{ $type }}')">
                            <div class="section-type-icon">
                                <i class="{{ $info['icon'] }}"></i>
                            </div>
                            <div class="section-type-name">{{ $info['name'] }}</div>
                            <div class="section-type-desc">{{ $info['description'] }}</div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="modal-footer" style="padding: 20px; border-top: 2px solid var(--border-light);">
            <button class="btn-save" onclick="addSelectedSection()" style="width: 100%;">
                <i class="fas fa-plus me-2"></i>Add Section
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    // Current selection
    let currentDepartment = '{{ $selectedDepartment ?? '' }}';
    let currentProgram = '{{ $selectedProgram ?? '' }}';
    let currentMajor = '{{ $selectedMajor ?? '' }}';
    let currentSectionId = null;
    let selectedSectionType = null;
    let sectionsData = @json($sectionTemplate['sections'] ?? []);

    // Initialize Sortable
    document.addEventListener('DOMContentLoaded', function() {
        const sectionList = document.getElementById('sectionList');
        if (sectionList) {
            new Sortable(sectionList, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function(evt) {
                    reorderSections();
                }
            });
        }
    });

    // Load programs for selected department
    function loadPrograms() {
        const dept = document.getElementById('departmentSelect').value;
        if (!dept) return;

        window.location.href = `{{ route('admin.program-sections.index') }}?department=${dept}`;
    }

    // Load program data
    function loadProgramData() {
        const programSelect = document.getElementById('programSelect');
        const [programSlug, majorSlug] = programSelect.value.split('|');
        const dept = document.getElementById('departmentSelect').value;

        if (!dept || !programSlug || !majorSlug) return;

        window.location.href = `{{ route('admin.program-sections.index') }}?department=${dept}&program=${programSlug}&major=${majorSlug}`;
    }

    // Select a section for editing
    function selectSection(sectionId) {
        currentSectionId = sectionId;

        // Update active state
        document.querySelectorAll('.section-item').forEach(el => {
            el.classList.remove('active');
            if (el.dataset.sectionId === sectionId) {
                el.classList.add('active');
            }
        });

        // Find section data
        const section = sectionsData.find(s => s.id === sectionId);
        if (!section) return;

        // Build editor form
        const editorContent = document.getElementById('editorContent');
        editorContent.innerHTML = buildEditorForm(section);
    }

    // Build editor form based on section type
    function buildEditorForm(section) {
        let formHtml = `
            <div class="editor-form-group">
                <label>Section Name</label>
                <input type="text" id="sectionName" value="${section.name}" onchange="updateSectionField('name', this.value)">
            </div>
        `;

        // Add section-specific fields based on type
        switch(section.type) {
            case 'program-hero':
                formHtml += buildHeroEditorFields(section);
                break;
            case 'program-overview':
                formHtml += buildOverviewEditorFields(section);
                break;
            case 'program-tuition':
                formHtml += buildTuitionEditorFields(section);
                break;
            case 'program-admissions':
                formHtml += buildAdmissionsEditorFields(section);
                break;
            case 'program-sidebar':
                formHtml += buildSidebarEditorFields(section);
                break;
            default:
                formHtml += buildGenericEditorFields(section);
        }

        formHtml += `
            <div class="api-field-info">
                <strong><i class="fas fa-info-circle me-1"></i>API Fields:</strong><br>
                Content from API is automatically loaded. Use <code>api_field</code> in settings to map data.
            </div>
        `;

        return formHtml;
    }

    // Hero section editor fields
    function buildHeroEditorFields(section) {
        const settings = section.settings || {};
        const content = section.content || {};
        const bgImage = content.background_image || settings.background_image || '';

        return `
            <div class="editor-form-group">
                <label><i class="fas fa-image me-2"></i>Background Image</label>
                <div class="image-upload-wrapper" style="margin-bottom: 10px;">
                    ${bgImage ? `
                        <div class="current-image" style="margin-bottom: 10px; position: relative;">
                            <img src="{{ asset('') }}${bgImage}" alt="Background" style="max-width: 100%; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid var(--border-light);">
                            <button type="button" onclick="removeHeroBackground()" style="position: absolute; top: 5px; right: 5px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; font-size: 12px;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    ` : ''}
                    <input type="file" id="heroBackgroundUpload" accept="image/*" onchange="uploadHeroBackground(this)" style="display: none;">
                    <button type="button" onclick="document.getElementById('heroBackgroundUpload').click()" class="btn-upload" style="width: 100%; padding: 12px; background: var(--light-bg); border: 2px dashed var(--border-light); border-radius: 8px; cursor: pointer; color: var(--text-light); font-weight: 600;">
                        <i class="fas fa-cloud-upload-alt me-2"></i>${bgImage ? 'Change Image' : 'Upload Background Image'}
                    </button>
                </div>
                <input type="text" id="heroBackgroundUrl" value="${bgImage}"
                       placeholder="Or enter image URL (e.g., assets/img/hero.jpg)"
                       onchange="updateContentField('background_image', this.value)">
                <small style="color: var(--text-light); display: block; margin-top: 5px;">Upload an image or enter a URL path</small>
            </div>
            <div class="editor-form-group">
                <label>Show Breadcrumb</label>
                <select onchange="updateSettingField('show_breadcrumb', this.value === 'true')">
                    <option value="true" ${settings.show_breadcrumb !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_breadcrumb === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Program Badge</label>
                <select onchange="updateSettingField('show_program_badge', this.value === 'true')">
                    <option value="true" ${settings.show_program_badge !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_program_badge === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Stats Cards</label>
                <select onchange="updateSettingField('show_stats', this.value === 'true')">
                    <option value="true" ${settings.show_stats !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_stats === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show CTA Buttons</label>
                <select onchange="updateSettingField('show_cta_buttons', this.value === 'true')">
                    <option value="true" ${settings.show_cta_buttons !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_cta_buttons === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Primary CTA Label</label>
                <input type="text" value="${content.primary_cta?.label || 'Apply Now'}"
                       onchange="updateContentField('primary_cta.label', this.value)">
            </div>
            <div class="editor-form-group">
                <label>Primary CTA URL</label>
                <input type="text" value="${content.primary_cta?.url || '/students-registrations'}"
                       onchange="updateContentField('primary_cta.url', this.value)">
            </div>
            <div class="editor-form-group">
                <label>Secondary CTA Label</label>
                <input type="text" value="${content.secondary_cta?.label || 'View Tuition'}"
                       onchange="updateContentField('secondary_cta.label', this.value)">
            </div>
            <div class="editor-form-group">
                <label>Secondary CTA URL</label>
                <input type="text" value="${content.secondary_cta?.url || '#tuition'}"
                       onchange="updateContentField('secondary_cta.url', this.value)">
            </div>
        `;
    }

    // Upload hero background image
    async function uploadHeroBackground(input) {
        if (!input.files || !input.files[0]) return;

        const file = input.files[0];
        const formData = new FormData();
        formData.append('image', file);
        formData.append('folder', 'program-heroes');

        try {
            const response = await fetch('/admin/media/upload', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const result = await response.json();

            if (result.success && result.path) {
                updateContentField('background_image', result.path);
                // Refresh the editor to show the new image
                selectSection(currentSectionId);
                showNotification('Background image uploaded successfully!', 'success');
            } else {
                showNotification(result.message || 'Failed to upload image', 'error');
            }
        } catch (error) {
            console.error('Upload error:', error);
            showNotification('Failed to upload image', 'error');
        }
    }

    // Remove hero background
    function removeHeroBackground() {
        updateContentField('background_image', '');
        document.getElementById('heroBackgroundUrl').value = '';
        selectSection(currentSectionId);
        showNotification('Background image removed', 'success');
    }

    // Overview section editor fields
    function buildOverviewEditorFields(section) {
        const settings = section.settings || {};

        return `
            <div class="editor-form-group">
                <label>Show Image Placeholder</label>
                <select onchange="updateSettingField('show_image_placeholder', this.value === 'true')">
                    <option value="true" ${settings.show_image_placeholder !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_image_placeholder === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Key Highlights</label>
                <select onchange="updateSettingField('show_key_highlights', this.value === 'true')">
                    <option value="true" ${settings.show_key_highlights !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_key_highlights === false ? 'selected' : ''}>No</option>
                </select>
            </div>
        `;
    }

    // Tuition section editor fields
    function buildTuitionEditorFields(section) {
        const settings = section.settings || {};
        const content = section.content || {};

        return `
            <div class="editor-form-group">
                <label>Section Title</label>
                <input type="text" value="${content.title || 'Tuition & Fees Breakdown'}"
                       onchange="updateContentField('title', this.value)">
            </div>
            <div class="editor-form-group">
                <label>Show Total Highlight</label>
                <select onchange="updateSettingField('show_total_highlight', this.value === 'true')">
                    <option value="true" ${settings.show_total_highlight !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_total_highlight === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Financial Aid Info</label>
                <select onchange="updateSettingField('show_financial_aid', this.value === 'true')">
                    <option value="true" ${settings.show_financial_aid !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_financial_aid === false ? 'selected' : ''}>No</option>
                </select>
            </div>
        `;
    }

    // Admissions section editor fields
    function buildAdmissionsEditorFields(section) {
        const settings = section.settings || {};
        const content = section.content || {};

        return `
            <div class="editor-form-group">
                <label>Section Title</label>
                <input type="text" value="${content.title || 'Admissions & Eligibility Requirements'}"
                       onchange="updateContentField('title', this.value)">
            </div>
            <div class="editor-form-group">
                <label>CTA Title</label>
                <input type="text" value="${content.cta_title || 'Ready to Start Your Journey?'}"
                       onchange="updateContentField('cta_title', this.value)">
            </div>
            <div class="editor-form-group">
                <label>Show Application Process</label>
                <select onchange="updateSettingField('show_application_process', this.value === 'true')">
                    <option value="true" ${settings.show_application_process !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_application_process === false ? 'selected' : ''}>No</option>
                </select>
            </div>
        `;
    }

    // Sidebar section editor fields
    function buildSidebarEditorFields(section) {
        const settings = section.settings || {};
        const content = section.content || {};

        return `
            <div class="editor-form-group">
                <label>Show Apply Card</label>
                <select onchange="updateSettingField('show_apply_card', this.value === 'true')">
                    <option value="true" ${settings.show_apply_card !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_apply_card === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Contact Card</label>
                <select onchange="updateSettingField('show_contact_card', this.value === 'true')">
                    <option value="true" ${settings.show_contact_card !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_contact_card === false ? 'selected' : ''}>No</option>
                </select>
            </div>
            <div class="editor-form-group">
                <label>Show Share Card</label>
                <select onchange="updateSettingField('show_share_card', this.value === 'true')">
                    <option value="true" ${settings.show_share_card !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${settings.show_share_card === false ? 'selected' : ''}>No</option>
                </select>
            </div>
        `;
    }

    // Generic editor fields
    function buildGenericEditorFields(section) {
        return `
            <div class="editor-form-group">
                <label>Visible</label>
                <select onchange="updateSectionField('visible', this.value === 'true')">
                    <option value="true" ${section.visible !== false ? 'selected' : ''}>Yes</option>
                    <option value="false" ${section.visible === false ? 'selected' : ''}>No</option>
                </select>
            </div>
        `;
    }

    // Update section field
    function updateSectionField(field, value) {
        const sectionIndex = sectionsData.findIndex(s => s.id === currentSectionId);
        if (sectionIndex === -1) return;

        sectionsData[sectionIndex][field] = value;
        saveSections();
    }

    // Update setting field
    function updateSettingField(field, value) {
        const sectionIndex = sectionsData.findIndex(s => s.id === currentSectionId);
        if (sectionIndex === -1) return;

        if (!sectionsData[sectionIndex].settings) {
            sectionsData[sectionIndex].settings = {};
        }
        sectionsData[sectionIndex].settings[field] = value;
        saveSections();
    }

    // Update content field
    function updateContentField(field, value) {
        const sectionIndex = sectionsData.findIndex(s => s.id === currentSectionId);
        if (sectionIndex === -1) return;

        if (!sectionsData[sectionIndex].content) {
            sectionsData[sectionIndex].content = {};
        }

        // Handle nested fields like 'primary_cta.label'
        const parts = field.split('.');
        let obj = sectionsData[sectionIndex].content;
        for (let i = 0; i < parts.length - 1; i++) {
            if (!obj[parts[i]]) obj[parts[i]] = {};
            obj = obj[parts[i]];
        }
        obj[parts[parts.length - 1]] = value;

        saveSections();
    }

    // Toggle section visibility
    function toggleVisibility(sectionId) {
        // Check if we have required data
        if (!currentDepartment || !currentProgram || !currentMajor) {
            showNotification('Please select a department and program first', 'error');
            // Revert checkbox state
            const checkbox = document.querySelector(`[data-section-id="${sectionId}"] input[type="checkbox"]`);
            if (checkbox) checkbox.checked = !checkbox.checked;
            return;
        }

        console.log('Toggle visibility:', { sectionId, currentDepartment, currentProgram, currentMajor });

        fetch(`{{ url('admin/program-sections') }}/${sectionId}/visibility`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Toggle response:', data);
            if (data.success) {
                // Use the returned visibility value from server
                const isNowVisible = data.visible;
                const item = document.querySelector(`[data-section-id="${sectionId}"]`);
                const checkbox = item.querySelector('input[type="checkbox"]');

                // Sync checkbox with server state
                checkbox.checked = isNowVisible;

                if (isNowVisible) {
                    item.classList.remove('hidden-section');
                } else {
                    item.classList.add('hidden-section');
                }

                // Update local data
                const section = sectionsData.find(s => s.id === sectionId);
                if (section) section.visible = isNowVisible;

                showNotification('Section visibility updated', 'success');
            } else {
                // Revert checkbox state on failure
                const checkbox = document.querySelector(`[data-section-id="${sectionId}"] input[type="checkbox"]`);
                if (checkbox) checkbox.checked = !checkbox.checked;
                showNotification(data.message || 'Failed to update visibility', 'error');
            }
        })
        .catch(error => {
            console.error('Toggle error:', error);
            // Revert checkbox state on error
            const checkbox = document.querySelector(`[data-section-id="${sectionId}"] input[type="checkbox"]`);
            if (checkbox) checkbox.checked = !checkbox.checked;
            showNotification('Error updating visibility', 'error');
        });
    }

    // Delete section
    function deleteSection(sectionId) {
        if (!currentDepartment || !currentProgram || !currentMajor) {
            showNotification('Please select a department and program first', 'error');
            return;
        }

        if (!confirm('Are you sure you want to delete this section?')) return;

        fetch(`{{ url('admin/program-sections') }}/${sectionId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove from UI
                const item = document.querySelector(`[data-section-id="${sectionId}"]`);
                item.remove();

                // Remove from local data
                sectionsData = sectionsData.filter(s => s.id !== sectionId);
                showNotification('Section deleted successfully', 'success');
            } else {
                showNotification(data.message || 'Failed to delete section', 'error');
            }
        })
        .catch(error => {
            console.error('Delete error:', error);
            showNotification('Error deleting section', 'error');
        });
    }

    // Reorder sections
    function reorderSections() {
        if (!currentDepartment || !currentProgram || !currentMajor) {
            return;
        }

        const items = document.querySelectorAll('.section-item');
        const sectionIds = Array.from(items).map(item => item.dataset.sectionId);

        fetch('{{ route('admin.program-sections.reorder') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor,
                section_ids: sectionIds
            })
        });
    }

    // Save sections
    function saveSections() {
        // Check if we have required data
        if (!currentDepartment || !currentProgram || !currentMajor) {
            showNotification('Please select a department and program first', 'error');
            return;
        }

        console.log('Saving sections:', { currentDepartment, currentProgram, currentMajor, sectionsCount: sectionsData.length });

        fetch('{{ route('admin.program-sections.save') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor,
                sections: sectionsData
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Save response:', data);
            if (data.success) {
                // Show success feedback
                showNotification('Sections saved successfully', 'success');
            } else {
                showNotification(data.message || 'Failed to save sections', 'error');
            }
        })
        .catch(error => {
            console.error('Save error:', error);
            showNotification('Error saving sections', 'error');
        });
    }

    // Add Section Modal
    function openAddSectionModal() {
        document.getElementById('addSectionModal').classList.add('show');
        selectedSectionType = null;
        document.querySelectorAll('.section-type-card').forEach(el => el.classList.remove('selected'));
        // Reset to program category
        filterSectionCategory('program');
    }

    function closeAddSectionModal() {
        document.getElementById('addSectionModal').classList.remove('show');
    }

    function filterSectionCategory(category) {
        // Update tab buttons
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('active');
            if (tab.dataset.category === category) {
                tab.classList.add('active');
            }
        });

        // Show/hide category sections
        document.querySelectorAll('.section-category').forEach(section => {
            section.style.display = 'none';
        });
        document.getElementById('category-' + category).style.display = 'block';

        // Clear selection when switching categories
        selectedSectionType = null;
        document.querySelectorAll('.section-type-card').forEach(el => el.classList.remove('selected'));
    }

    function selectSectionType(type) {
        selectedSectionType = type;
        document.querySelectorAll('.section-type-card').forEach(el => {
            el.classList.remove('selected');
            if (el.dataset.type === type) {
                el.classList.add('selected');
            }
        });
    }

    function addSelectedSection() {
        if (!selectedSectionType) {
            alert('Please select a section type');
            return;
        }

        if (!currentDepartment || !currentProgram || !currentMajor) {
            showNotification('Please select a department and program first', 'error');
            closeAddSectionModal();
            return;
        }

        fetch('{{ route('admin.program-sections.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor,
                section_type: selectedSectionType
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Server returned ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showNotification('Section added successfully', 'success');
                closeAddSectionModal();
                location.reload();
            } else {
                showNotification(data.error || 'Failed to add section', 'error');
            }
        })
        .catch(error => {
            console.error('Add section error:', error);
            showNotification('Error adding section', 'error');
        });
    }

    // Reset to default
    function resetToDefault() {
        if (!confirm('This will reset all sections to the default template. Are you sure?')) return;

        fetch('{{ route('admin.program-sections.reset') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                program: currentProgram,
                major: currentMajor
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }

    // Apply template to all programs
    function applyTemplateToAll() {
        if (!confirm('This will apply the current template to ALL programs in this department. Continue?')) return;

        fetch('{{ route('admin.program-sections.apply-template') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                department: currentDepartment,
                source_program: currentProgram,
                source_major: currentMajor
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
            }
        });
    }

    // Notification helper
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 350px;';
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
        `;
        document.body.appendChild(notification);

        setTimeout(() => notification.remove(), 3000);
    }
</script>
@endsection
