@extends('admin.layouts.app')

@section('title', 'Edit API: ' . $api['name'])

@section('styles')
<style>
    .form-section {
        background: var(--white);
        border-radius: var(--card-radius);
        padding: 30px;
        margin-bottom: 25px;
        border: 2px solid var(--border-light);
    }

    .form-section-header {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-light);
    }

    .form-section-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .form-section-header p {
        margin: 5px 0 0 0;
        color: var(--text-light);
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-dark);
    }

    .form-group label .required {
        color: var(--danger-color);
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid var(--border-light);
        border-radius: 5px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .form-text {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        color: var(--text-light);
    }

    .auth-fields {
        display: none;
        margin-top: 20px;
        padding: 20px;
        background: var(--light-bg);
        border-radius: 5px;
    }

    .auth-fields.active {
        display: block;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        padding-top: 20px;
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
        font-family: 'Courier New', monospace;
    }
</style>
@endsection

@section('content')
<div class="admin-content-header">
    <div class="header-left">
        <h1><i class="fas fa-edit"></i> Edit API</h1>
        <p>Update API configuration for {{ $api['name'] }}</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.api-registry.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Registry
        </a>
    </div>
</div>

<div class="admin-content-body">
    <form action="{{ route('admin.api-registry.update', $api['slug']) }}" method="POST" id="apiForm">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="form-section">
            <div class="form-section-header">
                <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                <p>General details about the API</p>
            </div>

            <div class="form-group">
                <label for="name">API Name <span class="required">*</span></label>
                <input type="text" name="name" id="name" class="form-control"
                       placeholder="e.g., Lead API v4" value="{{ old('name', $api['name']) }}" required>
                <small class="form-text">A friendly name to identify this API</small>
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control"
                          placeholder="Brief description of what this API provides"
                          style="min-height: 80px;">{{ old('description', $api['description'] ?? '') }}</textarea>
                <small class="form-text">Optional description</small>
            </div>

            <div class="form-group">
                <label for="api_type">API Type <span class="required">*</span></label>
                <select name="api_type" id="api_type" class="form-control" required>
                    <option value="rest" {{ old('api_type', $api['api_type']) == 'rest' ? 'selected' : '' }}>REST API</option>
                    <option value="graphql" {{ old('api_type', $api['api_type']) == 'graphql' ? 'selected' : '' }}>GraphQL</option>
                    <option value="soap" {{ old('api_type', $api['api_type']) == 'soap' ? 'selected' : '' }}>SOAP</option>
                </select>
            </div>
        </div>

        <!-- Connection Settings -->
        <div class="form-section">
            <div class="form-section-header">
                <h3><i class="fas fa-link"></i> Connection Settings</h3>
                <p>API endpoint and connection configuration</p>
            </div>

            <div class="form-group">
                <label for="base_url">Base URL <span class="required">*</span></label>
                <input type="url" name="base_url" id="base_url" class="form-control"
                       placeholder="https://api.example.com" value="{{ old('base_url', $api['base_url']) }}" required>
                <small class="form-text">The base URL without trailing slash</small>
                @error('base_url')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="department_endpoint">Department Endpoint <span class="required">*</span></label>
                <input type="text" name="department_endpoint" id="department_endpoint" class="form-control"
                       placeholder="/metadata/GetBrandSchools" value="{{ old('department_endpoint', $api['department_endpoint']) }}" required>
                <small class="form-text">The endpoint path to fetch departments</small>
                @error('department_endpoint')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="timeout">Timeout (seconds)</label>
                <input type="number" name="timeout" id="timeout" class="form-control"
                       value="{{ old('timeout', $api['timeout'] ?? 30) }}" min="5" max="120">
                <small class="form-text">How long to wait for API response (5-120 seconds)</small>
            </div>

            <div class="form-group">
                <label for="retry_attempts">Retry Attempts</label>
                <input type="number" name="retry_attempts" id="retry_attempts" class="form-control"
                       value="{{ old('retry_attempts', $api['retry_attempts'] ?? 3) }}" min="1" max="5">
                <small class="form-text">How many times to retry on failure (1-5)</small>
            </div>

            <div class="form-group">
                <label for="custom_headers">Custom Headers (JSON)</label>
                <textarea name="custom_headers" id="custom_headers" class="form-control"
                          placeholder='{"Accept": "application/json"}'>{{ old('custom_headers', !empty($api['custom_headers']) ? json_encode($api['custom_headers'], JSON_PRETTY_PRINT) : '') }}</textarea>
                <small class="form-text">Optional JSON object for custom HTTP headers</small>
                @error('custom_headers')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Authentication -->
        <div class="form-section">
            <div class="form-section-header">
                <h3><i class="fas fa-lock"></i> Authentication</h3>
                <p>Configure API authentication method</p>
            </div>

            <div class="form-group">
                <label for="auth_type">Authentication Type <span class="required">*</span></label>
                <select name="auth_type" id="auth_type" class="form-control" required>
                    <option value="none" {{ old('auth_type', $api['auth_type']) == 'none' ? 'selected' : '' }}>No Authentication</option>
                    <option value="api_key" {{ old('auth_type', $api['auth_type']) == 'api_key' ? 'selected' : '' }}>API Key</option>
                    <option value="bearer" {{ old('auth_type', $api['auth_type']) == 'bearer' ? 'selected' : '' }}>Bearer Token</option>
                    <option value="basic" {{ old('auth_type', $api['auth_type']) == 'basic' ? 'selected' : '' }}>Basic Auth</option>
                    <option value="oauth" {{ old('auth_type', $api['auth_type']) == 'oauth' ? 'selected' : '' }}>OAuth 2.0</option>
                </select>
            </div>

            <!-- API Key Fields -->
            <div class="auth-fields" id="auth_api_key">
                <div class="form-group">
                    <label for="api_key">API Key <span class="required">*</span></label>
                    <input type="text" name="api_key" id="api_key" class="form-control"
                           placeholder="Your API key" value="{{ old('api_key', $api['api_key'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="api_key_header">Header Name</label>
                    <input type="text" name="api_key_header" id="api_key_header" class="form-control"
                           placeholder="X-API-Key" value="{{ old('api_key_header', $api['api_key_header'] ?? 'X-API-Key') }}">
                    <small class="form-text">The header name where the API key will be sent</small>
                </div>
            </div>

            <!-- Bearer Token Fields -->
            <div class="auth-fields" id="auth_bearer">
                <div class="form-group">
                    <label for="bearer_token">Bearer Token <span class="required">*</span></label>
                    <input type="text" name="bearer_token" id="bearer_token" class="form-control"
                           placeholder="Your bearer token" value="{{ old('bearer_token', $api['bearer_token'] ?? '') }}">
                </div>
            </div>

            <!-- Basic Auth Fields -->
            <div class="auth-fields" id="auth_basic">
                <div class="form-group">
                    <label for="username">Username <span class="required">*</span></label>
                    <input type="text" name="username" id="username" class="form-control"
                           placeholder="Username" value="{{ old('username', $api['username'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Leave blank to keep current" value="{{ old('password') }}">
                    <small class="form-text">Leave blank to keep current password</small>
                </div>
            </div>

            <!-- OAuth Fields -->
            <div class="auth-fields" id="auth_oauth">
                <div class="form-group">
                    <label for="oauth_token_url">Token URL <span class="required">*</span></label>
                    <input type="url" name="oauth_token_url" id="oauth_token_url" class="form-control"
                           placeholder="https://oauth.example.com/token" value="{{ old('oauth_token_url', $api['oauth_token_url'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="oauth_client_id">Client ID <span class="required">*</span></label>
                    <input type="text" name="oauth_client_id" id="oauth_client_id" class="form-control"
                           placeholder="Your client ID" value="{{ old('oauth_client_id', $api['oauth_client_id'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="oauth_client_secret">Client Secret <span class="required">*</span></label>
                    <input type="password" name="oauth_client_secret" id="oauth_client_secret" class="form-control"
                           placeholder="Leave blank to keep current" value="{{ old('oauth_client_secret') }}">
                    <small class="form-text">Leave blank to keep current secret</small>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="form-section">
            <div class="form-section-header">
                <h3><i class="fas fa-toggle-on"></i> Status</h3>
                <p>Control whether this API is active</p>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $api['is_active'] ?? false) ? 'checked' : '' }}>
                    <strong>Active</strong>
                    <span style="color: var(--text-light); font-weight: normal;">(API will be used for syncing)</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Update API
            </button>
            <a href="{{ route('admin.api-registry.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const authTypeSelect = document.getElementById('auth_type');
    const authFields = document.querySelectorAll('.auth-fields');

    function toggleAuthFields() {
        const selectedType = authTypeSelect.value;

        // Hide all auth fields
        authFields.forEach(field => {
            field.classList.remove('active');
        });

        // Show selected auth fields
        if (selectedType !== 'none') {
            const targetField = document.getElementById('auth_' + selectedType);
            if (targetField) {
                targetField.classList.add('active');
            }
        }
    }

    // Initialize on page load
    toggleAuthFields();

    // Listen for changes
    authTypeSelect.addEventListener('change', toggleAuthFields);

    // Form validation
    document.getElementById('apiForm').addEventListener('submit', function(e) {
        const customHeaders = document.getElementById('custom_headers').value.trim();

        if (customHeaders) {
            try {
                JSON.parse(customHeaders);
            } catch (error) {
                e.preventDefault();
                alert('Invalid JSON in Custom Headers field. Please provide valid JSON or leave it empty.');
                return false;
            }
        }
    });
});
</script>
@endsection
