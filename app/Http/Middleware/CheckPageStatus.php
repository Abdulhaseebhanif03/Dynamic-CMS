<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CheckPageStatus
{
    public function handle($request, Closure $next)
    {
        $uri = '/' . trim($request->path(), '/');
        $path = trim($request->path(), '/');
        if ($uri === '/') $uri = '/home';

        // Skip admin routes
        if (str_starts_with($uri, '/admin')) {
            return $next($request);
        }

        // Skip program/academic routes (multi-segment URLs like Business-Management/academics)
        if (str_contains($path, '/')) {
            // Multi-segment URLs - let Laravel routing handle these
            // These include: {schoolSlug}/academics, {schoolSlug}/{programSlug}/{majorSlug}
            return $next($request);
        }

        // Check if this is a department endpoint
        $departmentPath = "content/departments/departments.json";
        if (Storage::exists($departmentPath)) {
            $data = json_decode(Storage::get($departmentPath), true);
            $departments = $data['departments'] ?? [];
            if (is_array($departments)) {
                foreach ($departments as $dept) {
                    if (isset($dept['endpoint']) && $dept['endpoint'] === $path) {
                        // This is a department page - let it through
                        return $next($request);
                    }
                }
            }
        }

        // Check if this is a custom page (Page Builder)
        $slug = trim($request->path(), '/');
        $customPagePath = "content/custom-pages/{$slug}.json";
        if (Storage::exists($customPagePath)) {
            // Let the CustomPageController handle validation
            return $next($request);
        }

        // Check database for regular pages
        $page = DB::table('global_pages')->where('route_uri', $uri)->first();

        if (!$page || !$page->is_active) {
            abort(404);
        }

        return $next($request);
    }
}
