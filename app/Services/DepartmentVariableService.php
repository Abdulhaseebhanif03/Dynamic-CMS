<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class DepartmentVariableService
{
    protected string $departmentsPath;

    public function __construct()
    {
        $this->departmentsPath = storage_path('app/content/departments/departments.json');
    }

    /**
     * Replace all variables in text (case-insensitive)
     */
    public function replaceVariables(string $content): string
    {
        $variables = $this->getGlobalVariables();

        foreach ($variables as $key => $value) {
            // Case-insensitive replacement
            $content = str_ireplace($key, $value, $content);
        }

        return $content;
    }

    /**
     * Replace variables in department object
     */
    public function replaceInDepartment(array $department): array
    {
        $fields = [
            'h1', 'h1_description',
            'h2', 'h2_description',
            'h3', 'h3_description',
            'h4', 'h4_description',
            'h5', 'h5_description',
            'h6', 'h6_description'
        ];

        foreach ($fields as $field) {
            if (!empty($department[$field])) {
                $department[$field] = $this->replaceVariables($department[$field]);
            }
        }

        return $department;
    }

    /**
     * Replace variables recursively in any array
     */
    public function replaceInArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = $this->replaceVariables($value);
            } elseif (is_array($value)) {
                $data[$key] = $this->replaceInArray($value);
            }
        }

        return $data;
    }

    /**
     * Get global variables
     */
    public function getGlobalVariables(): array
    {
        return Cache::remember('department_variables', 3600, function () {
            $data = $this->getDepartmentsData();
            return $data['variables'] ?? [
                '[Var_BrandName]' => 'EduCVE',
                '[Var_BrandShortName]' => 'EduCVE'
            ];
        });
    }

    /**
     * Set variable
     */
    public function setVariable(string $name, string $value): bool
    {
        $data = $this->getDepartmentsData();

        if (!isset($data['variables'])) {
            $data['variables'] = [];
        }

        $data['variables'][$name] = $value;

        file_put_contents(
            $this->departmentsPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        Cache::forget('department_variables');

        return true;
    }

    /**
     * Get all variables for editing
     */
    public function getAllVariables(): array
    {
        return $this->getGlobalVariables();
    }

    /**
     * Update multiple variables
     */
    public function updateVariables(array $variables): bool
    {
        $data = $this->getDepartmentsData();
        $data['variables'] = $variables;

        file_put_contents(
            $this->departmentsPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        Cache::forget('department_variables');

        return true;
    }

    /**
     * Get departments data
     */
    protected function getDepartmentsData(): array
    {
        if (!file_exists($this->departmentsPath)) {
            return [
                'departments' => [],
                'last_synced' => null,
                'variables' => []
            ];
        }

        return json_decode(file_get_contents($this->departmentsPath), true) ?? [];
    }
}
