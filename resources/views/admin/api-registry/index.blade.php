@extends('admin.layouts.app')

@section('title', 'API Registry Management')

@section('styles')
<style>
    .api-card {
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px solid var(--border-light);
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .api-card:hover {
        border-color: var(--primary-light);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .api-card.active {
        border-color: var(--success-color);
        background: rgba(40, 167, 69, 0.02);
    }

    .api-card.inactive {
        opacity: 0.7;
        border-color: var(--border-light);
    }

    .api-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .api-info h4 {
        margin: 0 0 5px 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .api-info p {
        margin: 0;
        color: var(--text-light);
        font-size: 14px;
    }

    .api-status {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-badge.success {
        background: #d4edda;
        color: #155724;
    }

    .status-badge.warning {
        background: #fff3cd;
        color: #856404;
    }

    .status-badge.danger {
        background: #f8d7da;
        color: #721c24;
    }

    .status-badge.secondary {
        background: #e2e3e5;
        color: #383d41;
    }

    .api-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .api-detail {
        font-size: 13px;
    }

    .api-detail strong {
        display: block;
        color: var(--text-light);
        margin-bottom: 3px;
        font-weight: 500;
    }

    .api-detail span {
        color: var(--text-dark);
        font-weight: 600;
    }

    .api-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--white);
        border-radius: var(--card-radius);
        border: 2px dashed var(--border-light);
    }

    .empty-state i {
        font-size: 64px;
        color: var(--text-light);
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-state h3 {
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-light);
        margin-bottom: 25px;
    }

    .api-error {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 4px;
        padding: 10px 15px;
        margin-top: 10px;
        font-size: 13px;
        color: #856404;
    }

    .sync-info {
        font-size: 12px;
        color: var(--text-light);
        margin-top: 5px;
    }
</style>
@endsection

@section('content')
<div class="admin-content-header">
    <div class="header-left">
        <h1><i class="fas fa-plug"></i> API Registry Management</h1>
        <p>Manage external API connections for department data</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.api-registry.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Register New API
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
    @if(count($apis) > 0)
        @foreach($apis as $api)
        <div class="api-card {{ $api['is_active'] ? 'active' : 'inactive' }}">
            <div class="api-header">
                <div class="api-info">
                    <h4>{{ $api['name'] }}</h4>
                    <p>{{ $api['description'] ?? 'No description provided' }}</p>
                    @if(!empty($api['last_synced_at']))
                    <div class="sync-info">
                        <i class="fas fa-sync"></i> Last synced: {{ \Carbon\Carbon::parse($api['last_synced_at'])->diffForHumans() }}
                    </div>
                    @endif
                </div>
                <div class="api-status">
                    <span class="status-badge {{ $api['is_active'] ? 'success' : 'secondary' }}">
                        {{ $api['is_active'] ? 'Active' : 'Inactive' }}
                    </span>
                    @if(isset($api['sync_status']))
                        @if($api['sync_status'] === 'success')
                        <span class="status-badge success">
                            <i class="fas fa-check"></i> Synced
                        </span>
                        @elseif($api['sync_status'] === 'error')
                        <span class="status-badge danger">
                            <i class="fas fa-exclamation-triangle"></i> Error
                        </span>
                        @else
                        <span class="status-badge warning">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                        @endif
                    @endif
                </div>
            </div>

            <div class="api-details">
                <div class="api-detail">
                    <strong>API Type</strong>
                    <span>{{ strtoupper($api['api_type']) }}</span>
                </div>
                <div class="api-detail">
                    <strong>Base URL</strong>
                    <span>{{ $api['base_url'] }}</span>
                </div>
                <div class="api-detail">
                    <strong>Auth Type</strong>
                    <span>{{ ucfirst($api['auth_type']) }}</span>
                </div>
                <div class="api-detail">
                    <strong>Endpoint</strong>
                    <span>{{ $api['department_endpoint'] }}</span>
                </div>
                <div class="api-detail">
                    <strong>Timeout</strong>
                    <span>{{ $api['timeout'] }}s</span>
                </div>
                <div class="api-detail">
                    <strong>Retry Attempts</strong>
                    <span>{{ $api['retry_attempts'] }}</span>
                </div>
            </div>

            @if(!empty($api['sync_error']))
            <div class="api-error">
                <i class="fas fa-exclamation-circle"></i> {{ $api['sync_error'] }}
            </div>
            @endif

            <div class="api-actions">
                <button class="btn btn-sm btn-info" onclick="testApi('{{ $api['slug'] }}')">
                    <i class="fas fa-vial"></i> Test Connection
                </button>
                <form action="{{ route('admin.api-registry.sync', $api['slug']) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="fas fa-sync"></i> Sync Now
                    </button>
                </form>
                <a href="{{ route('admin.api-registry.edit', $api['slug']) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.api-registry.destroy', $api['slug']) }}" method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Are you sure you want to delete this API? All department data from this API will remain but you won\'t be able to sync updates.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    @else
        <div class="empty-state">
            <i class="fas fa-plug"></i>
            <h3>No APIs Registered</h3>
            <p>Get started by registering your first API to sync department data</p>
            <a href="{{ route('admin.api-registry.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Register Your First API
            </a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function testApi(slug) {
    const btn = event.target.closest('button');
    const originalContent = btn.innerHTML;

    // Show loading state
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing...';

    fetch(`/admin/api-registry/${slug}/test`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalContent;

        if (data.success) {
            alert(`✓ Connection Successful!\n\nStatus Code: ${data.status_code}\nResponse Time: ${data.response_time}ms\n\nThe API is responding correctly.`);
        } else {
            alert(`✗ Connection Failed\n\n${data.message}`);
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalContent;
        alert('Error testing API: ' + error.message);
    });
}
</script>
@endsection
