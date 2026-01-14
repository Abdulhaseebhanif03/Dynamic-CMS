@extends('admin.layouts.app')

@section('title', 'Edit Department Template - ' . $api['name'])

@section('styles')
<style>
    .page-builder-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-builder-header h1 {
        font-size: 24px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .api-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .info-banner {
        background: linear-gradient(135deg, #e8f4fd 0%, #f3e8ff 100%);
        border-left: 4px solid #667eea;
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        gap: 15px;
        align-items: flex-start;
    }

    .info-banner-icon {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #667eea;
        font-size: 20px;
        flex-shrink: 0;
    }

    .info-banner-content h4 {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0 0 8px 0;
    }

    .info-banner-content p {
        font-size: 14px;
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    .template-variables {
        background: #fff8e6;
        border: 2px dashed #cc8a00;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .template-variables h5 {
        font-size: 14px;
        font-weight: 600;
        color: #cc8a00;
        margin: 0 0 10px 0;
    }

    .template-variables code {
        background: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 13px;
        color: #cc8a00;
        margin-right: 10px;
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 10px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        color: white;
    }

    .btn-back {
        background: #f3f4f6;
        color: #6b7280;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .simple-notice {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 40px;
        text-align: center;
        max-width: 800px;
        margin: 40px auto;
    }

    .simple-notice h3 {
        font-size: 24px;
        color: #1a1a2e;
        margin-bottom: 15px;
    }

    .simple-notice p {
        font-size: 16px;
        color: #666;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .features-list {
        text-align: left;
        max-width: 600px;
        margin: 25px auto;
    }

    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 15px;
        color: #555;
    }

    .feature-item i {
        color: #667eea;
        font-size: 18px;
        margin-top: 2px;
    }
</style>
@endsection

@section('content')
<div class="page-builder-header">
    <h1>
        <i class="fas fa-university"></i>
        Edit Department Template
        <span class="api-badge">{{ $api['name'] }}</span>
    </h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.page-builder.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
        <button type="button" class="btn btn-save" onclick="window.location.reload()">
            <i class="fas fa-sync"></i> Refresh
        </button>
    </div>
</div>

<div class="info-banner">
    <div class="info-banner-icon">
        <i class="fas fa-info-circle"></i>
    </div>
    <div class="info-banner-content">
        <h4>Department Template System</h4>
        <p>
            This template applies to <strong>all {{ $api['department_count'] }} departments</strong> from <strong>{{ $api['name'] }}</strong>.
            Each department page will dynamically use this template structure with their own data.
        </p>
    </div>
</div>

<div class="template-variables">
    <h5><i class="fas fa-code me-2"></i>Available Template Variables</h5>
    <div>
        <code>{department_name}</code>
        <code>{department_description}</code>
        <code>{department_slug}</code>
        <span style="font-size: 12px; color: #666;">Use these placeholders in your content - they'll be replaced with actual department data</span>
    </div>
</div>

<div class="simple-notice">
    <div style="font-size: 48px; color: #667eea; margin-bottom: 20px;">
        <i class="fas fa-tools"></i>
    </div>
    <h3>Department Template Editor</h3>
    <p>
        The department template system allows you to create a single template that applies to all departments from <strong>{{ $api['name'] }}</strong>.
        This ensures consistent design across all department pages while allowing dynamic content per department.
    </p>

    <div class="features-list">
        <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Single Template, Multiple Pages:</strong> Edit once, update all {{ $api['department_count'] }} departments
            </div>
        </div>
        <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Dynamic Content:</strong> Each department automatically shows its own name, description, and data
            </div>
        </div>
        <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Template Variables:</strong> Use placeholders like <code>{department_name}</code> that auto-fill
            </div>
        </div>
        <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Consistent Branding:</strong> All departments share the same professional design
            </div>
        </div>
    </div>

    <div class="alert alert-info text-start mt-4" style="max-width: 600px; margin: 20px auto;">
        <h5><i class="fas fa-lightbulb me-2"></i>How It Works</h5>
        <ol style="margin-bottom: 0; padding-left: 20px;">
            <li>Template is stored in: <code>storage/app/content/department-templates/{{ $api['slug'] }}.json</code></li>
            <li>When a user visits a department page, the system loads this template</li>
            <li>Template variables are replaced with actual department data from the API</li>
            <li>All sections render with department-specific content automatically</li>
        </ol>
    </div>

    <div style="margin-top: 30px;">
        <p style="font-size: 14px; color: #888;">
            <i class="fas fa-info-circle me-1"></i>
            Currently viewing template for API: <strong>{{ $api['name'] }}</strong> ({{ $api['department_count'] }} departments)
        </p>
    </div>
</div>

<!-- Template Data (Hidden, for reference) -->
<div class="alert alert-secondary mt-4" style="max-width: 800px; margin: 0 auto;">
    <h6><i class="fas fa-database me-2"></i>Template Structure</h6>
    <pre style="background: #f8f9fa; padding: 15px; border-radius: 8px; max-height: 300px; overflow-y: auto;">{{ json_encode($template, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
</div>

@endsection

@section('scripts')
<script>
    console.log('Department Template Editor Loaded');
    console.log('API:', @json($api));
    console.log('Template:', @json($template));
    console.log('Section Library Available:', @json(array_keys($sectionLibrary)));
</script>
@endsection
