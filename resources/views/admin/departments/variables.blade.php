@extends('admin.layouts.app')

@section('title', 'Department Variables')

@section('styles')
<style>
    .variables-section {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        padding: 30px;
        margin-bottom: 25px;
    }

    .section-header {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-light);
    }

    .section-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .section-header p {
        margin: 5px 0 0 0;
        color: var(--text-light);
        font-size: 14px;
    }

    .variable-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--light-bg);
        border-radius: 8px;
        margin-bottom: 15px;
        border: 1px solid var(--border-light);
    }

    .variable-name {
        flex: 0 0 250px;
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: var(--primary-color);
        font-size: 14px;
    }

    .variable-value-input {
        flex: 1;
    }

    .variable-value-input input {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid var(--border-light);
        border-radius: 5px;
        font-size: 14px;
    }

    .variable-value-input input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .variable-actions {
        flex: 0 0 auto;
    }

    .add-variable-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
    }

    .form-group {
        flex: 1;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-dark);
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid var(--border-light);
        border-radius: 5px;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .info-box {
        background: #e3f2fd;
        border-left: 4px solid #1976d2;
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 25px;
    }

    .info-box h4 {
        margin: 0 0 10px 0;
        font-size: 16px;
        color: #1976d2;
    }

    .info-box ul {
        margin: 10px 0 0 0;
        padding-left: 20px;
    }

    .info-box li {
        margin-bottom: 5px;
        color: #1565c0;
    }

    .info-box code {
        background: rgba(255, 255, 255, 0.7);
        padding: 2px 6px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        color: #0d47a1;
    }

    .btn-delete {
        padding: 8px 12px;
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-delete:hover {
        background: #c82333;
    }
</style>
@endsection

@section('content')
<div class="admin-content-header">
    <div class="header-left">
        <h1><i class="fas fa-code"></i> Department Variables</h1>
        <p>Manage dynamic variables used in department content</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Departments
        </a>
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
    <!-- Information Box -->
    <div class="info-box">
        <h4><i class="fas fa-info-circle"></i> How Variables Work</h4>
        <p>Variables are placeholders that get replaced with actual values in department content. They allow you to maintain consistent branding across all departments.</p>
        <ul>
            <li>Variables must follow the format: <code>[Var_VariableName]</code></li>
            <li>Example: <code>[Var_BrandName]</code> will be replaced with your brand name</li>
            <li>Variables are case-sensitive</li>
            <li>Changes apply to all departments automatically</li>
        </ul>
    </div>

    <!-- Existing Variables -->
    <div class="variables-section">
        <div class="section-header">
            <h3><i class="fas fa-list"></i> Existing Variables</h3>
            <p>Edit values or delete variables below</p>
        </div>

        <form action="{{ route('admin.departments.variables.update') }}" method="POST">
            @csrf

            @if(count($variables) > 0)
                @foreach($variables as $key => $value)
                <div class="variable-item">
                    <div class="variable-name">
                        {{ $key }}
                    </div>
                    <div class="variable-value-input">
                        <input type="text"
                               name="variables[{{ $key }}]"
                               value="{{ $value }}"
                               placeholder="Enter value"
                               required>
                    </div>
                    <div class="variable-actions">
                        <button type="button"
                                class="btn-delete"
                                onclick="deleteVariable('{{ $key }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach

                <div style="margin-top: 25px;">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Save All Changes
                    </button>
                </div>
            @else
                <div style="text-align: center; padding: 40px; color: var(--text-light);">
                    <i class="fas fa-code" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                    <p>No variables defined yet. Add your first variable below.</p>
                </div>
            @endif
        </form>
    </div>

    <!-- Add New Variable -->
    <div class="variables-section">
        <div class="section-header">
            <h3><i class="fas fa-plus-circle"></i> Add New Variable</h3>
            <p>Create a new variable for use in department content</p>
        </div>

        <form action="{{ route('admin.departments.variables.add') }}" method="POST" class="add-variable-form">
            @csrf

            <div class="form-group">
                <label for="var_name">Variable Name</label>
                <input type="text"
                       name="name"
                       id="var_name"
                       class="form-control"
                       placeholder="[Var_BrandName]"
                       pattern="\[Var_[A-Za-z0-9_]+\]"
                       title="Format: [Var_VariableName] - Only letters, numbers, and underscores allowed"
                       required>
                <small style="color: var(--text-light); font-size: 12px;">
                    Format: [Var_VariableName] - Only letters, numbers, and underscores
                </small>
            </div>

            <div class="form-group">
                <label for="var_value">Value</label>
                <input type="text"
                       name="value"
                       id="var_value"
                       class="form-control"
                       placeholder="EduCVE"
                       required>
            </div>

            <div>
                <button type="submit" class="btn btn-success btn-lg" style="margin-top: 30px;">
                    <i class="fas fa-plus"></i> Add Variable
                </button>
            </div>
        </form>
    </div>

    <!-- Usage Examples -->
    <div class="variables-section">
        <div class="section-header">
            <h3><i class="fas fa-book"></i> Usage Examples</h3>
            <p>How to use variables in your API department content</p>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; font-family: 'Courier New', monospace; font-size: 13px;">
            <div style="margin-bottom: 15px;">
                <strong style="color: var(--text-dark);">In API Response:</strong>
                <pre style="margin: 10px 0; padding: 15px; background: white; border-radius: 5px; overflow-x: auto;">
{
  "H1": "Welcome to [Var_BrandName]",
  "H1Description": "Study at [Var_BrandName] and unlock your potential",
  "H2": "About [Var_BrandShortName]",
  ...
}</pre>
            </div>

            <div>
                <strong style="color: var(--text-dark);">After Variable Replacement:</strong>
                <pre style="margin: 10px 0; padding: 15px; background: white; border-radius: 5px; overflow-x: auto;">
{
  "H1": "Welcome to EduCVE",
  "H1Description": "Study at EduCVE and unlock your potential",
  "H2": "About EduCVE",
  ...
}</pre>
            </div>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 5px;">
            <strong style="color: #856404;"><i class="fas fa-lightbulb"></i> Pro Tip:</strong>
            <p style="margin: 5px 0 0 0; color: #856404;">
                Variables are replaced automatically when departments are displayed. Update a variable here and it will change across all departments instantly!
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteVariable(variableName) {
    if (!confirm(`Are you sure you want to delete the variable "${variableName}"?\n\nThis will remove it from all department content.`)) {
        return;
    }

    // Remove the variable item from the form
    const variableItem = event.target.closest('.variable-item');
    if (variableItem) {
        variableItem.remove();
    }

    // Submit the form to save changes
    alert('Variable will be deleted when you click "Save All Changes"');
}

// Auto-format variable name input
document.getElementById('var_name')?.addEventListener('input', function(e) {
    let value = e.target.value;

    // If user doesn't start with [, add it
    if (value && !value.startsWith('[')) {
        value = '[' + value;
    }

    // If user doesn't have Var_ after [, add it
    if (value === '[' || (value.startsWith('[') && !value.startsWith('[Var_'))) {
        value = '[Var_' + value.slice(1);
    }

    // Auto-close bracket if needed
    if (value && !value.endsWith(']') && value.length > 5) {
        // Don't auto-close while typing
    }

    e.target.value = value;
});

// Validate on blur
document.getElementById('var_name')?.addEventListener('blur', function(e) {
    let value = e.target.value;
    if (value && !value.endsWith(']')) {
        e.target.value = value + ']';
    }
});
</script>
@endsection
