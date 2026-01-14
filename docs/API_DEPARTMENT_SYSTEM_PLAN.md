# API-Driven Dynamic Department System - Implementation Plan

## Project Overview

Transform the static department system into a fully dynamic, API-driven architecture where departments, their content, routes, and navigation are automatically managed through external API integration.

---

## 1. System Architecture

### High-Level Flow
```
External API
    ↓
API Registry Service (register multiple APIs)
    ↓
Department Sync Service (fetch & cache)
    ↓
Route Generator (dynamic routes)
    ↓
Navigation Builder (menu integration)
    ↓
Page Manager Integration
    ↓
Department Controller (render pages)
    ↓
Department Views (partials with API data)
```

### Components

#### A. API Registry System
- Store multiple API configurations
- Manage API credentials securely
- Support different API types (REST, GraphQL, SOAP)
- Handle authentication (API keys, OAuth, Bearer tokens)

#### B. Department Sync Service
- Fetch departments from registered APIs
- Cache API responses (database + file cache)
- Handle API failures with fallback
- Schedule automatic syncing (cron jobs)
- Validate API response structure

#### C. Dynamic Route Generator
- Generate routes dynamically on application boot
- Route pattern: `/{endpoint}` (e.g., /Business-Management)
- Cache routes for performance
- Refresh routes when departments sync

#### D. Navigation Integration
- Inject departments into main navigation
- Support nested menu structure
- Category-based grouping (if needed)
- Active state management

#### E. Page Manager Integration
- Show departments alongside static pages
- Enable/disable departments
- Reorder departments in menu
- Custom department page settings

#### F. Department Controller
- Handle department page requests
- Load cached department data
- Pass data to appropriate partials
- Handle 404 for invalid departments
- Variable replacement ([Var_BrandName])

---

## 2. Database Schema

### Table: `api_registries`
```sql
CREATE TABLE api_registries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT NULL,
    api_type ENUM('rest', 'graphql', 'soap') DEFAULT 'rest',
    base_url VARCHAR(500) NOT NULL,
    auth_type ENUM('none', 'api_key', 'bearer', 'oauth', 'basic') DEFAULT 'none',

    -- Encrypted credentials
    api_key TEXT NULL,
    bearer_token TEXT NULL,
    username VARCHAR(255) NULL,
    password TEXT NULL,
    oauth_config JSON NULL,

    -- Headers and settings
    custom_headers JSON NULL,
    timeout INT DEFAULT 30,
    retry_attempts INT DEFAULT 3,

    -- Endpoints
    department_endpoint VARCHAR(500) NULL,

    -- Status
    is_active BOOLEAN DEFAULT true,
    last_synced_at TIMESTAMP NULL,
    sync_status ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    sync_error TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Table: `departments`
```sql
CREATE TABLE departments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    api_registry_id BIGINT UNSIGNED NULL,

    -- Department identifiers
    school_id INT NULL,
    school_name VARCHAR(255) NOT NULL,
    endpoint VARCHAR(255) UNIQUE NOT NULL,

    -- Content (from API)
    h1 TEXT NULL,
    h1_description TEXT NULL,
    h2 TEXT NULL,
    h2_description TEXT NULL,
    h3 TEXT NULL,
    h3_description TEXT NULL,
    h4 TEXT NULL,
    h4_description TEXT NULL,
    h5 TEXT NULL,
    h5_description TEXT NULL,
    h6 TEXT NULL,
    h6_description TEXT NULL,

    -- Full API response (for flexibility)
    raw_data JSON NULL,

    -- Display settings
    is_visible BOOLEAN DEFAULT true,
    menu_order INT DEFAULT 0,

    -- SEO
    meta_title VARCHAR(255) NULL,
    meta_description TEXT NULL,
    meta_keywords TEXT NULL,

    -- Status
    sync_status ENUM('synced', 'outdated', 'error') DEFAULT 'synced',
    last_synced_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (api_registry_id) REFERENCES api_registries(id) ON DELETE SET NULL,
    INDEX idx_endpoint (endpoint),
    INDEX idx_is_visible (is_visible),
    INDEX idx_menu_order (menu_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Table: `department_variables`
```sql
CREATE TABLE department_variables (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variable_name VARCHAR(100) NOT NULL,
    variable_value TEXT NOT NULL,
    description TEXT NULL,
    is_global BOOLEAN DEFAULT true,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_variable (variable_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default variables
INSERT INTO department_variables (variable_name, variable_value, description, is_global) VALUES
('[Var_BrandName]', 'EduCVE', 'Full brand name', true),
('[Var_BrandShortName]', 'EduCVE', 'Short brand name', true);
```

### Table: `api_logs`
```sql
CREATE TABLE api_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    api_registry_id BIGINT UNSIGNED NULL,

    endpoint VARCHAR(500) NOT NULL,
    method VARCHAR(10) DEFAULT 'GET',
    request_headers JSON NULL,
    request_body TEXT NULL,

    response_status INT NULL,
    response_headers JSON NULL,
    response_body LONGTEXT NULL,
    response_time_ms INT NULL,

    error_message TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (api_registry_id) REFERENCES api_registries(id) ON DELETE CASCADE,
    INDEX idx_api_registry (api_registry_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 3. Service Layer Architecture

### A. ApiRegistryService.php
**Location:** `app/Services/ApiRegistryService.php`

**Responsibilities:**
- CRUD operations for API registries
- Encrypt/decrypt API credentials
- Test API connectivity
- Manage API configurations

**Key Methods:**
```php
public function create(array $data): ApiRegistry
public function update(int $id, array $data): bool
public function delete(int $id): bool
public function testConnection(int $id): array
public function getActiveApis(): Collection
public function encryptCredentials(array $credentials): string
public function decryptCredentials(string $encrypted): array
```

### B. DepartmentSyncService.php
**Location:** `app/Services/DepartmentSyncService.php`

**Responsibilities:**
- Fetch departments from APIs
- Sync with database
- Handle sync errors
- Cache responses
- Schedule periodic syncs

**Key Methods:**
```php
public function syncAll(): array
public function syncFromApi(int $apiId): array
public function fetchDepartments(ApiRegistry $api): array
public function saveDepartments(array $departments, int $apiId): void
public function purgeStaleDepartments(int $apiId): void
public function getCachedDepartments(): Collection
public function refreshCache(): void
```

### C. DepartmentRouteService.php
**Location:** `app/Services/DepartmentRouteService.php`

**Responsibilities:**
- Generate dynamic routes
- Cache route definitions
- Register routes at runtime
- Handle route conflicts

**Key Methods:**
```php
public function generateRoutes(): void
public function registerDynamicRoutes(): void
public function getCachedRoutes(): array
public function clearRouteCache(): void
public function checkRouteConflicts(string $endpoint): bool
```

### D. DepartmentNavigationService.php
**Location:** `app/Services/DepartmentNavigationService.php`

**Responsibilities:**
- Build navigation menu with departments
- Sort and organize menu items
- Handle active states
- Inject into global navigation

**Key Methods:**
```php
public function buildDepartmentMenu(): array
public function getDepartmentsForMenu(): Collection
public function injectIntoGlobalNavigation(array $navigation): array
public function sortMenuItems(Collection $departments): Collection
```

### E. DepartmentVariableService.php
**Location:** `app/Services/DepartmentVariableService.php`

**Responsibilities:**
- Replace variables in content
- Manage global variables
- Support custom per-department variables

**Key Methods:**
```php
public function replaceVariables(string $content): string
public function getGlobalVariables(): array
public function setVariable(string $name, string $value): void
public function replaceInDepartment(Department $department): Department
```

### F. ApiClientService.php
**Location:** `app/Services/ApiClientService.php`

**Responsibilities:**
- Make HTTP requests to APIs
- Handle authentication
- Retry logic
- Error handling
- Response validation

**Key Methods:**
```php
public function request(string $method, string $url, array $options = []): Response
public function get(string $url, array $headers = []): Response
public function post(string $url, array $data = [], array $headers = []): Response
public function withAuth(ApiRegistry $api): self
public function withRetry(int $attempts): self
public function setTimeout(int $seconds): self
```

---

## 4. Controller Structure

### DepartmentController.php
**Location:** `app/Http/Controllers/DepartmentController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Services\DepartmentVariableService;
use App\Services\ThemeService;

class DepartmentController extends BasePageController
{
    protected DepartmentVariableService $variableService;
    protected ThemeService $themeService;

    /**
     * Display a department page by endpoint
     */
    public function show(string $endpoint)
    {
        // Find department by endpoint
        $department = Department::where('endpoint', $endpoint)
            ->where('is_visible', true)
            ->firstOrFail();

        // Replace variables in content
        $department = $this->variableService->replaceInDepartment($department);

        // Get active theme
        $theme = $this->themeService->getActiveTheme();

        // Load globals (header, footer, navigation)
        $globals = $this->loadGlobals();

        // Prepare section data for partials
        $sections = [
            'hero' => [
                'title' => $department->h1,
                'description' => $department->h1_description
            ],
            'about' => [
                'title' => $department->h2,
                'description' => $department->h2_description
            ],
            'featured' => [
                'title' => $department->h3,
                'description' => $department->h3_description
            ],
            'stats' => [
                'title' => $department->h4,
                'description' => $department->h4_description
            ],
            'rankings' => [
                'title' => $department->h5,
                'description' => $department->h5_description
            ],
            'unlock' => [
                'title' => $department->h6,
                'description' => $department->h6_description
            ]
        ];

        return view('pages.departments.show', array_merge($globals, [
            'department' => $department,
            'sections' => $sections,
            'theme' => $theme,
            'page_title' => $department->school_name,
            'page_meta' => [
                'title' => $department->meta_title ?? $department->school_name,
                'description' => $department->meta_description ?? $department->h1_description
            ]
        ]));
    }
}
```

### Admin/ApiRegistryController.php
**Location:** `app/Http/Controllers/Admin/ApiRegistryController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ApiRegistryService;
use App\Services\DepartmentSyncService;
use Illuminate\Http\Request;

class ApiRegistryController extends Controller
{
    /**
     * Display API registry list
     */
    public function index()
    {
        $apis = ApiRegistry::with('departments')->get();
        return view('admin.api-registry.index', compact('apis'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.api-registry.create');
    }

    /**
     * Store new API
     */
    public function store(Request $request, ApiRegistryService $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:100|unique:api_registries,slug',
            'base_url' => 'required|url',
            'api_type' => 'required|in:rest,graphql,soap',
            'auth_type' => 'required|in:none,api_key,bearer,oauth,basic',
            'api_key' => 'nullable|string',
            'bearer_token' => 'nullable|string',
            'department_endpoint' => 'required|string'
        ]);

        $api = $service->create($validated);

        return redirect()->route('admin.api-registry.index')
            ->with('success', 'API registered successfully!');
    }

    /**
     * Test API connection
     */
    public function test(int $id, ApiRegistryService $service)
    {
        $result = $service->testConnection($id);

        return response()->json($result);
    }

    /**
     * Sync departments from API
     */
    public function sync(int $id, DepartmentSyncService $service)
    {
        $result = $service->syncFromApi($id);

        return response()->json($result);
    }

    /**
     * Sync all APIs
     */
    public function syncAll(DepartmentSyncService $service)
    {
        $results = $service->syncAll();

        return redirect()->back()
            ->with('success', "Synced {$results['success']} APIs successfully!");
    }
}
```

### Admin/DepartmentController.php
**Location:** `app/Http/Controllers/Admin/DepartmentController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display departments list
     */
    public function index()
    {
        $departments = Department::with('apiRegistry')
            ->orderBy('menu_order')
            ->get();

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Update department visibility
     */
    public function updateVisibility(int $id, Request $request)
    {
        $department = Department::findOrFail($id);
        $department->is_visible = $request->boolean('is_visible');
        $department->save();

        return response()->json(['success' => true]);
    }

    /**
     * Update menu order
     */
    public function updateOrder(Request $request)
    {
        foreach ($request->order as $order => $id) {
            Department::where('id', $id)->update(['menu_order' => $order]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Force resync single department
     */
    public function resync(int $id, DepartmentSyncService $service)
    {
        $department = Department::with('apiRegistry')->findOrFail($id);

        if (!$department->apiRegistry) {
            return response()->json(['error' => 'No API linked'], 400);
        }

        $result = $service->syncFromApi($department->apiRegistry->id);

        return response()->json($result);
    }
}
```

---

## 5. Route Configuration

### Dynamic Route Registration

**File:** `app/Providers/RouteServiceProvider.php`

```php
public function boot()
{
    $this->configureRateLimiting();

    $this->routes(function () {
        // Standard routes
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        // Dynamic department routes
        $this->registerDepartmentRoutes();
    });
}

protected function registerDepartmentRoutes()
{
    // Get cached departments
    $departments = Cache::remember('department_routes', 3600, function () {
        return \App\Models\Department::where('is_visible', true)
            ->pluck('endpoint')
            ->toArray();
    });

    // Register each department route
    foreach ($departments as $endpoint) {
        Route::middleware('web')
            ->get("/{$endpoint}", [DepartmentController::class, 'show'])
            ->name("department.{$endpoint}");
    }
}
```

### Static Routes

**File:** `routes/web.php`

```php
// Admin - API Registry Management
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/api-registry', [ApiRegistryController::class, 'index'])
        ->name('admin.api-registry.index');
    Route::get('/api-registry/create', [ApiRegistryController::class, 'create'])
        ->name('admin.api-registry.create');
    Route::post('/api-registry', [ApiRegistryController::class, 'store'])
        ->name('admin.api-registry.store');
    Route::get('/api-registry/{id}/edit', [ApiRegistryController::class, 'edit'])
        ->name('admin.api-registry.edit');
    Route::put('/api-registry/{id}', [ApiRegistryController::class, 'update'])
        ->name('admin.api-registry.update');
    Route::delete('/api-registry/{id}', [ApiRegistryController::class, 'destroy'])
        ->name('admin.api-registry.destroy');

    // API Testing & Sync
    Route::post('/api-registry/{id}/test', [ApiRegistryController::class, 'test'])
        ->name('admin.api-registry.test');
    Route::post('/api-registry/{id}/sync', [ApiRegistryController::class, 'sync'])
        ->name('admin.api-registry.sync');
    Route::post('/api-registry/sync-all', [ApiRegistryController::class, 'syncAll'])
        ->name('admin.api-registry.sync-all');

    // Department Management
    Route::get('/departments', [Admin\DepartmentController::class, 'index'])
        ->name('admin.departments.index');
    Route::post('/departments/{id}/visibility', [Admin\DepartmentController::class, 'updateVisibility'])
        ->name('admin.departments.visibility');
    Route::post('/departments/order', [Admin\DepartmentController::class, 'updateOrder'])
        ->name('admin.departments.order');
    Route::post('/departments/{id}/resync', [Admin\DepartmentController::class, 'resync'])
        ->name('admin.departments.resync');
});
```

---

## 6. View Structure

### Department Show Page
**File:** `resources/views/pages/departments/show.blade.php`

```blade
@extends('layouts.home-v1')

@section('content')
    {{-- Hero Section --}}
    @include('partials.page-builder.hero-v1', [
        'hero' => [
            'data' => [
                'title' => $sections['hero']['title'],
                'description' => $sections['hero']['description']
            ]
        ]
    ])

    {{-- About Section --}}
    @include('partials.page-builder.about-v2', [
        'about' => [
            'data' => [
                'title' => $sections['about']['title'],
                'description' => $sections['about']['description']
            ]
        ]
    ])

    {{-- Featured Section --}}
    @if(!empty($sections['featured']['title']))
        @include('partials.page-builder.featured-v1', [
            'featured' => [
                'data' => [
                    'title' => $sections['featured']['title'],
                    'description' => $sections['featured']['description']
                ]
            ]
        ])
    @endif

    {{-- Stats Section --}}
    @if(!empty($sections['stats']['title']))
        @include('partials.departments.stats', [
            'stats' => $sections['stats']
        ])
    @endif

    {{-- Rankings Section --}}
    @if(!empty($sections['rankings']['title']))
        @include('partials.departments.rankings', [
            'rankings' => $sections['rankings']
        ])
    @endif

    {{-- Unlock Section --}}
    @if(!empty($sections['unlock']['title']))
        @include('partials.departments.unlock', [
            'unlock' => $sections['unlock']
        ])
    @endif
@endsection
```

### Admin - API Registry Index
**File:** `resources/views/admin/api-registry/index.blade.php`

```blade
@extends('admin.layouts.app')

@section('title', 'API Registry')

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-plug me-3"></i>API Registry</h1>
        <p>Manage external API integrations</p>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>Registered APIs</h5>
            <div>
                <a href="{{ route('admin.api-registry.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add API
                </a>
                <form action="{{ route('admin.api-registry.sync-all') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-sync"></i> Sync All
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Base URL</th>
                        <th>Departments</th>
                        <th>Last Synced</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($apis as $api)
                    <tr>
                        <td>{{ $api->name }}</td>
                        <td><span class="badge bg-info">{{ strtoupper($api->api_type) }}</span></td>
                        <td><code>{{ Str::limit($api->base_url, 30) }}</code></td>
                        <td>{{ $api->departments->count() }}</td>
                        <td>{{ $api->last_synced_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>
                            @if($api->sync_status === 'success')
                                <span class="badge bg-success">Success</span>
                            @elseif($api->sync_status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="testApi({{ $api->id }})">
                                <i class="fas fa-vial"></i> Test
                            </button>
                            <button class="btn btn-sm btn-success" onclick="syncApi({{ $api->id }})">
                                <i class="fas fa-sync"></i> Sync
                            </button>
                            <a href="{{ route('admin.api-registry.edit', $api->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
```

---

## 7. Navigation Integration

### Update BasePageController

**File:** `app/Http/Controllers/BasePageController.php`

```php
protected function loadGlobals(): array
{
    $basePath = storage_path('app/content/global-json/');

    $globals = [
        'fonts'         => json_decode(@file_get_contents($basePath . 'global-fonts.json'), true) ?? [],
        'colors'        => json_decode(@file_get_contents($basePath . 'global-colors.json'), true) ?? [],
        'logos'         => json_decode(@file_get_contents($basePath . 'global-logos.json'), true) ?? [],
        'navigation'    => json_decode(@file_get_contents($basePath . 'global-navigation.json'), true) ?? [],
        'text'          => json_decode(@file_get_contents($basePath . 'global-text.json'), true) ?? [],
        'global_images' => json_decode(@file_get_contents($basePath . 'global-images.json'), true) ?? [],
        'seo'           => json_decode(@file_get_contents($basePath . 'global-seo.json'), true) ?? [],
    ];

    // Inject departments into navigation
    $navigationService = app(\App\Services\DepartmentNavigationService::php);
    $globals['navigation'] = $navigationService->injectIntoGlobalNavigation($globals['navigation']);

    return $globals;
}
```

---

## 8. Cron Job Setup

### Schedule Department Sync

**File:** `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    // Sync departments from APIs every hour
    $schedule->call(function () {
        $service = app(\App\Services\DepartmentSyncService::class);
        $service->syncAll();
    })->hourly()->name('sync-departments');

    // Clear old API logs (keep last 30 days)
    $schedule->call(function () {
        \App\Models\ApiLog::where('created_at', '<', now()->subDays(30))->delete();
    })->daily()->name('cleanup-api-logs');
}
```

### Manual Artisan Command

**File:** `app/Console/Commands/SyncDepartments.php`

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DepartmentSyncService;

class SyncDepartments extends Command
{
    protected $signature = 'departments:sync {--api= : Specific API ID to sync}';
    protected $description = 'Sync departments from registered APIs';

    public function handle(DepartmentSyncService $service)
    {
        $this->info('Starting department sync...');

        if ($apiId = $this->option('api')) {
            $result = $service->syncFromApi($apiId);
            $this->info("Synced {$result['count']} departments from API {$apiId}");
        } else {
            $results = $service->syncAll();
            $this->info("Synced {$results['success']} APIs successfully!");
        }

        $this->info('Sync completed!');
    }
}
```

---

## 9. Security Considerations

### API Credentials Encryption
```php
// In ApiRegistryService.php
use Illuminate\Support\Facades\Crypt;

public function encryptCredentials(array $credentials): string
{
    return Crypt::encryptString(json_encode($credentials));
}

public function decryptCredentials(string $encrypted): array
{
    return json_decode(Crypt::decryptString($encrypted), true);
}
```

### Rate Limiting
```php
// In routes/web.php
Route::middleware(['throttle:60,1'])->group(function () {
    // Department routes
});
```

### API Request Validation
```php
// In ApiClientService.php
protected function validateResponse($response, ApiRegistry $api): bool
{
    // Check status code
    if (!$response->successful()) {
        throw new ApiException("API returned {$response->status()}");
    }

    // Validate response structure
    $data = $response->json();
    if (!isset($data['StatusCode']) || $data['StatusCode'] !== 200) {
        throw new ApiException("Invalid API response structure");
    }

    return true;
}
```

---

## 10. Implementation Timeline

### Phase 1: Foundation (Week 1)
- ✅ Create database migrations
- ✅ Create models (ApiRegistry, Department, DepartmentVariable)
- ✅ Setup service classes structure
- ✅ Create admin routes and basic controllers

### Phase 2: API Management (Week 1-2)
- ✅ Implement ApiRegistryService
- ✅ Build ApiClientService
- ✅ Create API registry CRUD UI
- ✅ Implement API testing functionality

### Phase 3: Department Sync (Week 2)
- ✅ Implement DepartmentSyncService
- ✅ Create sync command and cron job
- ✅ Build department management UI
- ✅ Implement variable replacement system

### Phase 4: Dynamic Routes (Week 2-3)
- ✅ Implement DepartmentRouteService
- ✅ Register dynamic routes at boot
- ✅ Create DepartmentController
- ✅ Build department show views

### Phase 5: Navigation Integration (Week 3)
- ✅ Implement DepartmentNavigationService
- ✅ Inject departments into menu
- ✅ Update Page Manager integration
- ✅ Test navigation updates

### Phase 6: Testing & Polish (Week 3-4)
- ✅ Unit tests for services
- ✅ Integration tests for API sync
- ✅ Error handling refinement
- ✅ Performance optimization
- ✅ Documentation

---

## 11. Testing Strategy

### Unit Tests
```php
// tests/Unit/Services/DepartmentSyncServiceTest.php
public function test_sync_departments_from_api()
{
    $api = ApiRegistry::factory()->create();
    $service = app(DepartmentSyncService::class);

    $result = $service->syncFromApi($api->id);

    $this->assertTrue($result['success']);
    $this->assertDatabaseHas('departments', [
        'api_registry_id' => $api->id
    ]);
}
```

### Feature Tests
```php
// tests/Feature/DepartmentPageTest.php
public function test_department_page_renders()
{
    $department = Department::factory()->create([
        'endpoint' => 'business-management',
        'is_visible' => true
    ]);

    $response = $this->get('/business-management');

    $response->assertStatus(200);
    $response->assertSee($department->school_name);
}
```

---

## 12. Performance Optimization

### Caching Strategy
```php
// Cache department routes (1 hour)
Cache::remember('department_routes', 3600, function () {
    return Department::visible()->pluck('endpoint')->toArray();
});

// Cache department data (30 minutes)
Cache::remember("department.{$endpoint}", 1800, function () use ($endpoint) {
    return Department::where('endpoint', $endpoint)->first();
});

// Cache navigation with departments (1 hour)
Cache::remember('navigation_with_departments', 3600, function () {
    return $navigationService->buildDepartmentMenu();
});
```

### Database Indexing
- Index on `endpoint` for fast lookups
- Index on `is_visible` for menu building
- Index on `menu_order` for sorting
- Composite index on `(is_visible, menu_order)` for menu queries

### Eager Loading
```php
// In DepartmentController
$department = Department::with('apiRegistry')
    ->where('endpoint', $endpoint)
    ->firstOrFail();
```

---

## 13. Error Handling

### API Failure Fallback
```php
try {
    $departments = $apiClient->get($api->department_endpoint);
} catch (\Exception $e) {
    // Log error
    Log::error("API sync failed: {$e->getMessage()}");

    // Use cached data
    return $this->getCachedDepartments();
}
```

### 404 Handling
```php
// In DepartmentController
$department = Department::where('endpoint', $endpoint)
    ->where('is_visible', true)
    ->firstOr(function () {
        abort(404, 'Department not found');
    });
```

---

## 14. Next Steps

Once this plan is approved, implementation order:

1. ✅ Create migrations and run them
2. ✅ Create models with relationships
3. ✅ Build service classes (start with ApiClientService)
4. ✅ Create admin controllers and views
5. ✅ Implement sync functionality
6. ✅ Setup dynamic routes
7. ✅ Build frontend department pages
8. ✅ Integrate with navigation
9. ✅ Test thoroughly
10. ✅ Deploy and monitor

---

## Questions Before Implementation?

- Authentication strategy for different API types?
- Webhook support needed for real-time updates?
- Multi-language support for departments?
- Custom fields/metadata per department?
- Version control for API changes?

**Ready to start implementation once approved!** 🚀
