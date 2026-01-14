<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProgramService
{
    protected string $baseUrl = 'https://leadapiv4.gocrmlive.com';
    protected int $cacheTime = 3600; // 1 hour

    /**
     * Get featured programs for a school
     * Data flows: API → JSON file → View
     */
    public function getFeaturedPrograms(string $schoolSlug): array
    {
        $jsonPath = "content/api-data/programs/{$schoolSlug}/featured.json";
        $cacheKey = "featured_programs_{$schoolSlug}";

        return Cache::remember($cacheKey, $this->cacheTime, function () use ($schoolSlug, $jsonPath) {
            // Try to fetch fresh data from API
            $apiData = $this->fetchFromApi(
                "/metadata/GetSchoolProgramMajorsFeatured",
                ['schoolSlug' => $schoolSlug]
            );

            if (!empty($apiData)) {
                // Save to JSON for persistence and admin visibility
                $this->saveToJson($jsonPath, [
                    'school_slug' => $schoolSlug,
                    'type' => 'featured_programs',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            // Fallback to JSON file if API fails
            return $this->loadFromJson($jsonPath);
        });
    }

    /**
     * Get all programs grouped by program type (Associate, Bachelors, Masters, etc.)
     * Data flows: API → JSON file → View
     */
    public function getProgramsByType(string $schoolSlug): array
    {
        $jsonPath = "content/api-data/programs/{$schoolSlug}/by-type.json";
        $cacheKey = "programs_by_type_{$schoolSlug}";

        return Cache::remember($cacheKey, $this->cacheTime, function () use ($schoolSlug, $jsonPath) {
            // Try to fetch fresh data from API
            $apiData = $this->fetchFromApi(
                "/metadata/GetProgramWithProgramTypes",
                ['schoolSlug' => $schoolSlug]
            );

            if (!empty($apiData)) {
                // Save to JSON for persistence and admin visibility
                $this->saveToJson($jsonPath, [
                    'school_slug' => $schoolSlug,
                    'type' => 'programs_by_type',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            // Fallback to JSON file if API fails
            return $this->loadFromJson($jsonPath);
        });
    }

    /**
     * Get course details for specific school + program + major
     * Data flows: API → JSON file → View
     */
    public function getCourseDetails(string $schoolSlug, string $programSlug, string $majorSlug): ?array
    {
        $jsonPath = "content/api-data/programs/{$schoolSlug}/{$programSlug}/{$majorSlug}.json";
        $cacheKey = "course_details_{$schoolSlug}_{$programSlug}_{$majorSlug}";

        return Cache::remember($cacheKey, $this->cacheTime, function () use ($schoolSlug, $programSlug, $majorSlug, $jsonPath) {
            // Try to fetch fresh data from API
            $apiData = $this->fetchFromApi(
                "/metadata/GetCourseDetailsBySchoolProgramMajorSlug",
                [
                    'schoolSlug' => $schoolSlug,
                    'programSlug' => $programSlug,
                    'majorSlug' => $majorSlug
                ]
            );

            if (!empty($apiData)) {
                // Save to JSON for persistence and admin visibility
                $this->saveToJson($jsonPath, [
                    'school_slug' => $schoolSlug,
                    'program_slug' => $programSlug,
                    'major_slug' => $majorSlug,
                    'type' => 'course_details',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            // Fallback to JSON file if API fails
            $json = $this->loadFromJson($jsonPath);
            return $json['data'] ?? null;
        });
    }

    /**
     * Get all departments/schools list
     * Data flows: API → JSON file → View
     */
    public function getAllDepartments(): array
    {
        $jsonPath = "content/api-data/departments/all.json";
        $cacheKey = "all_departments";

        return Cache::remember($cacheKey, $this->cacheTime * 24, function () use ($jsonPath) {
            // Try to fetch fresh data from API
            $apiData = $this->fetchFromApi("/metadata/GetSchools");

            if (!empty($apiData)) {
                // Save to JSON for persistence
                $this->saveToJson($jsonPath, [
                    'type' => 'departments',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            // Fallback to JSON file if API fails
            return $this->loadFromJson($jsonPath);
        });
    }

    /**
     * Get site details
     */
    public function getSiteDetails(int $siteId = 6): ?array
    {
        $jsonPath = "content/api-data/site/details.json";
        $cacheKey = "site_details_{$siteId}";

        return Cache::remember($cacheKey, $this->cacheTime * 24, function () use ($siteId, $jsonPath) {
            $apiData = $this->fetchFromApi("/metadata/GetSiteDetails", ['siteId' => $siteId]);

            if (!empty($apiData)) {
                $this->saveToJson($jsonPath, [
                    'site_id' => $siteId,
                    'type' => 'site_details',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            $json = $this->loadFromJson($jsonPath);
            return $json['data'] ?? null;
        });
    }

    /**
     * Get tuition fees for all programs
     */
    public function getTuitionFees(): array
    {
        $jsonPath = "content/api-data/tuition/fees.json";
        $cacheKey = "tuition_fees_all";

        return Cache::remember($cacheKey, $this->cacheTime * 24, function () use ($jsonPath) {
            $apiData = $this->fetchFromApi("/metadata/GetTutionFeesByPrograms");

            if (!empty($apiData)) {
                $this->saveToJson($jsonPath, [
                    'type' => 'tuition_fees',
                    'fetched_at' => now()->toIso8601String(),
                    'data' => $apiData
                ]);
                return $apiData;
            }

            return $this->loadFromJson($jsonPath);
        });
    }

    /**
     * Fetch data from API
     */
    protected function fetchFromApi(string $endpoint, array $params = []): mixed
    {
        try {
            $response = Http::timeout(30)->get("{$this->baseUrl}{$endpoint}", $params);

            if ($response->successful()) {
                $data = $response->json();
                return $data['Data'] ?? $data ?? [];
            }

            \Log::warning("API request failed: {$endpoint}", [
                'status' => $response->status(),
                'params' => $params
            ]);
            return null;

        } catch (\Exception $e) {
            \Log::error("API request exception: {$endpoint}", [
                'error' => $e->getMessage(),
                'params' => $params
            ]);
            return null;
        }
    }

    /**
     * Save data to JSON file
     */
    protected function saveToJson(string $path, array $data): bool
    {
        try {
            // Ensure directory exists
            $dir = dirname($path);
            if (!Storage::exists($dir)) {
                Storage::makeDirectory($dir);
            }

            Storage::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            return true;

        } catch (\Exception $e) {
            \Log::error("Failed to save JSON: {$path}", ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Load data from JSON file
     */
    protected function loadFromJson(string $path): array
    {
        try {
            if (Storage::exists($path)) {
                $json = json_decode(Storage::get($path), true);
                return $json['data'] ?? $json ?? [];
            }
        } catch (\Exception $e) {
            \Log::error("Failed to load JSON: {$path}", ['error' => $e->getMessage()]);
        }

        return [];
    }

    /**
     * Force refresh data from API and update JSON
     */
    public function refreshProgramData(string $schoolSlug): array
    {
        // Clear cache
        $this->clearCache($schoolSlug);

        // Re-fetch all data (will update JSON files)
        return [
            'featured' => $this->getFeaturedPrograms($schoolSlug),
            'by_type' => $this->getProgramsByType($schoolSlug),
        ];
    }

    /**
     * Force refresh course details
     */
    public function refreshCourseDetails(string $schoolSlug, string $programSlug, string $majorSlug): ?array
    {
        Cache::forget("course_details_{$schoolSlug}_{$programSlug}_{$majorSlug}");
        return $this->getCourseDetails($schoolSlug, $programSlug, $majorSlug);
    }

    /**
     * Clear all program caches
     */
    public function clearCache(string $schoolSlug = null): void
    {
        if ($schoolSlug) {
            Cache::forget("featured_programs_{$schoolSlug}");
            Cache::forget("programs_by_type_{$schoolSlug}");
        } else {
            // Clear all program-related caches
            Cache::flush();
        }
    }

    /**
     * Get JSON file path for a program
     */
    public function getJsonPath(string $type, string $schoolSlug, string $programSlug = null, string $majorSlug = null): string
    {
        return match($type) {
            'featured' => "content/api-data/programs/{$schoolSlug}/featured.json",
            'by_type' => "content/api-data/programs/{$schoolSlug}/by-type.json",
            'course_details' => "content/api-data/programs/{$schoolSlug}/{$programSlug}/{$majorSlug}.json",
            default => "content/api-data/{$type}.json"
        };
    }
}
