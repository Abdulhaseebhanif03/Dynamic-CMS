<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateDepartmentJsonFiles extends Command
{
    protected $signature = 'departments:generate-json';
    protected $description = 'Generate individual JSON files for each department from departments.json';

    public function handle()
    {
        $departmentsFile = 'content/departments/departments.json';

        if (!Storage::exists($departmentsFile)) {
            $this->error('departments.json not found!');
            return 1;
        }

        $data = json_decode(Storage::get($departmentsFile), true);
        $departments = $data['departments'] ?? [];

        if (empty($departments)) {
            $this->error('No departments found in departments.json');
            return 1;
        }

        $this->info("Found " . count($departments) . " departments. Generating JSON files...");

        foreach ($departments as $dept) {
            $endpoint = $dept['endpoint'];
            $fileName = "content/departments/{$endpoint}.json";

            // Skip if file already exists
            if (Storage::exists($fileName)) {
                $this->warn("Skipping {$endpoint}.json - already exists");
                continue;
            }

            $json = $this->buildDepartmentJson($dept);

            Storage::put($fileName, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            $this->info("Created: {$endpoint}.json");
        }

        $this->info('Done! All department JSON files generated.');
        return 0;
    }

    protected function buildDepartmentJson(array $dept): array
    {
        $schoolName = $dept['school_name'];
        $h1 = $dept['h1'] ?? "College of {$schoolName}";
        $h1Desc = $dept['h1_description'] ?? '';
        $h2 = $dept['h2'] ?? "About the {$schoolName}";
        $h2Desc = $dept['h2_description'] ?? '';
        $h3 = $dept['h3'] ?? "Unlock Your Future";
        $h3Desc = $dept['h3_description'] ?? '';
        $h4 = $dept['h4'] ?? 'Industry-Ready Graduates';
        $h4Desc = $dept['h4_description'] ?? '';
        $h5 = $dept['h5'] ?? 'Internships & Co-Op Opportunities';
        $h5Desc = $dept['h5_description'] ?? '';
        $h6 = $dept['h6'] ?? 'Diverse Specializations';
        $h6Desc = $dept['h6_description'] ?? '';

        return [
            'page_title' => $h1,
            'page_meta' => [
                'title' => $h1,
                'description' => $h1Desc
            ],
            'hero' => [
                'visible' => true,
                'data' => [
                    'bg' => 'assets/img/others/page_heading_bg.jpg',
                    'title' => strtoupper($h1),
                    'text' => $h1Desc,
                    'shapes' => [
                        'shape_3' => 'assets/img/others/page_heading_shape_3.svg',
                        'shape_4' => 'assets/img/others/page_heading_shape_4.svg',
                        'shape_5' => 'assets/img/others/page_heading_shape_5.svg'
                    ],
                    'cta_buttons' => [
                        [
                            'label' => 'Apply Now',
                            'url' => '/students-registrations',
                            'style' => 'primary'
                        ],
                        [
                            'label' => 'Request Info',
                            'url' => '/contact',
                            'style' => 'secondary'
                        ]
                    ]
                ]
            ],
            'featured_programs' => [
                'visible' => true,
                'data' => [
                    'heading' => [
                        'title' => 'Featured Programs',
                        'subtitle' => "At {$h1}"
                    ],
                    'programs' => [],
                    'cta' => [
                        'text' => 'Explore All Programs',
                        'url' => "/{$dept['endpoint']}/academics"
                    ],
                    'source' => 'api',
                    'api_endpoint' => $dept['endpoint']
                ]
            ],
            'about' => [
                'visible' => true,
                'data' => [
                    'title' => strtoupper($h2),
                    'subtitle' => '',
                    'text' => $h2Desc,
                    'image' => 'assets/img/home_1/about_img_1.jpg',
                    'image_2' => 'assets/img/home_1/about_img_2.jpg',
                    'show_video' => true,
                    'video_url' => 'https://www.youtube.com/embed/rRid6GCJtgc'
                ]
            ],
            'stats' => [
                'visible' => true,
                'data' => [
                    [
                        'value' => '15+',
                        'label' => 'Years of Excellence'
                    ],
                    [
                        'value' => '95%',
                        'label' => 'Employment Rate'
                    ],
                    [
                        'value' => '50+',
                        'label' => 'Industry Partners'
                    ],
                    [
                        'value' => '10K+',
                        'label' => 'Alumni Network'
                    ]
                ]
            ],
            'features' => [
                'visible' => true,
                'data' => [
                    'title' => strtoupper($h3),
                    'text' => $h3Desc,
                    'features' => [
                        [
                            'title' => $h4,
                            'text' => $h4Desc,
                            'icon' => 'fas fa-graduation-cap'
                        ],
                        [
                            'title' => $h5,
                            'text' => $h5Desc,
                            'icon' => 'fas fa-briefcase'
                        ],
                        [
                            'title' => $h6,
                            'text' => $h6Desc,
                            'icon' => 'fas fa-users'
                        ]
                    ],
                    'cta' => [
                        'label' => 'Apply Now',
                        'url' => '/students-registrations'
                    ]
                ]
            ],
            'cta' => [
                'visible' => true,
                'data' => [
                    'title' => 'Ready to Start Your Journey?',
                    'description' => 'Take the first step towards your future. Apply now and join our community of scholars.',
                    'buttons' => [
                        [
                            'label' => 'Apply Now',
                            'url' => '/students-registrations',
                            'style' => 'primary'
                        ],
                        [
                            'label' => 'Schedule a Visit',
                            'url' => '/contact',
                            'style' => 'outline'
                        ]
                    ],
                    'background_image' => 'assets/img/others/cta_bg.jpg'
                ]
            ]
        ];
    }
}
