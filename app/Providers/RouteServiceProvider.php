<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Services\DepartmentSyncService;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Register dynamic department routes BEFORE web.php
            // This ensures program routes ({schoolSlug}/academics, etc.) are registered first
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // REMOVED: Don't register department routes here
            // Department routes are now handled by CustomPageController->show()
            // which checks if a slug matches a department endpoint
            // $this->registerDepartmentRoutes();
        });
    }

    /**
     * Register dynamic department routes from JSON
     */
    protected function registerDepartmentRoutes(): void
    {
        try {
            $syncService = app(DepartmentSyncService::class);
            $departments = $syncService->getVisibleDepartments();

            foreach ($departments as $department) {
                $endpoint = $department['endpoint'] ?? null;

                if ($endpoint) {
                    Route::middleware('web')
                        ->get("/{$endpoint}", function() use ($endpoint) {
                            return app(DepartmentController::class)->show($endpoint);
                        })
                        ->name("department.{$endpoint}");
                }
            }
        } catch (\Exception $e) {
            // Silently fail during boot to prevent application crash
            // Departments will be available after first sync
            \Log::warning('Failed to register department routes', [
                'error' => $e->getMessage()
            ]);
        }
    }
}
