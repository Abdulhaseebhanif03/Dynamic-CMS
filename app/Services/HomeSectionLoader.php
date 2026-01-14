<?php

namespace App\Services;

/**
 * Loads section data from home JSON files and merges with page-specific overrides
 */
class HomeSectionLoader
{
    /**
     * Load section data from home JSON file
     *
     * @param string $sectionName e.g., 'hero', 'about', 'courses'
     * @param string $version e.g., 'v1', 'v2', 'v3'
     * @param array $overrides Page-specific overrides from custom page JSON
     * @return array Complete section data with defaults and overrides merged
     */
    public static function loadSectionData(string $sectionName, string $version, array $overrides = []): array
    {
        // Build path to home JSON file
        $homeVersion = 'home-' . $version;
        $jsonPath = storage_path("app/content/{$homeVersion}.json");

        // Load home JSON file
        if (!file_exists($jsonPath)) {
            // Fallback to empty defaults if home JSON doesn't exist
            return self::mergeWithDefaults($sectionName, $overrides);
        }

        $homeData = json_decode(file_get_contents($jsonPath), true);

        if (!$homeData || !isset($homeData[$sectionName])) {
            // Section doesn't exist in this home version
            return self::mergeWithDefaults($sectionName, $overrides);
        }

        // Get default section data from home JSON
        $sectionData = $homeData[$sectionName];

        // Check if data is nested under a "data" key (common pattern in home JSONs)
        if (isset($sectionData['data']) && is_array($sectionData['data'])) {
            $defaults = $sectionData['data'];
        } else {
            $defaults = $sectionData;
        }

        // Deep merge: overrides take precedence over defaults
        return self::deepMerge($defaults, $overrides);
    }

    /**
     * Deep merge two arrays, with second array taking precedence
     *
     * @param array $defaults Default values
     * @param array $overrides Override values
     * @return array Merged array
     */
    protected static function deepMerge(array $defaults, array $overrides): array
    {
        $result = $defaults;

        foreach ($overrides as $key => $value) {
            if (is_array($value) && isset($result[$key]) && is_array($result[$key])) {
                // Recursively merge arrays
                $result[$key] = self::deepMerge($result[$key], $value);
            } else {
                // Override the value
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * Provide minimal defaults when home JSON doesn't exist
     *
     * @param string $sectionName
     * @param array $overrides
     * @return array
     */
    protected static function mergeWithDefaults(string $sectionName, array $overrides): array
    {
        $defaults = [
            'subtitle' => ucfirst($sectionName),
            'title' => 'Default ' . ucfirst($sectionName) . ' Title',
            'description' => 'This section has no default content. Please edit to add your content.',
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];

        return self::deepMerge($defaults, $overrides);
    }
}
