<?php

namespace App\Services;

/**
 * Adapts page builder's simple data structure to home section's complex structure
 */
class SectionDataAdapter
{
    /**
     * Convert page builder data to home section format
     */
    public static function adaptToHomeSection(string $sectionName, array $builderData, string $version = 'v1'): array
    {
        $method = 'adapt' . ucfirst($sectionName);

        if (method_exists(self::class, $method)) {
            return self::$method($builderData, $version);
        }

        // Default adaptation - pass through with some sensible defaults
        return self::adaptDefault($sectionName, $builderData);
    }

    /**
     * Adapt hero section data
     * Returns format based on version (v1 = string title, v2 = array title)
     */
    protected static function adaptHero(array $data, string $version = 'v1'): array
    {
        // Get the raw title
        $rawTitle = $data['title'] ?? 'Your Amazing Title Here';

        // Parse title into parts for v2 format
        $titleParts = self::parseTitleWithSpan($rawTitle);

        // Common fields for all versions
        $adapted = [
            'background' => $data['background'] ?? 'assets/img/home_1/hero_bg_1.jpg',
            'subtitle' => $data['subtitle'] ?? $data['description'] ?? 'Welcome to Our Site',
            'description' => $data['description'] ?? 'Add your description here.',
            // Home sections expect primary_btn directly (not nested in buttons)
            'primary_btn' => [
                'text' => $data['primary_btn']['text'] ?? 'Get Started',
                'link' => $data['primary_btn']['link'] ?? '#'
            ],
            // Buttons array for multi-button layouts (home-v1 hero uses this)
            'buttons' => [
                [
                    'text' => $data['primary_btn']['text'] ?? 'Apply Now',
                    'link' => $data['primary_btn']['link'] ?? '#',
                    'icon' => 'arrow'
                ],
                [
                    'text' => $data['secondary_btn']['text'] ?? 'Request Info',
                    'link' => $data['secondary_btn']['link'] ?? '#',
                    'icon' => 'info'
                ]
            ]
        ];

        // Version-specific fields
        if ($version === 'v2') {
            $adapted['title'] = [
                'before' => $titleParts['before'],
                'highlight' => $titleParts['highlight'],
                'highlight_shape' => 'underline',
                'after' => $titleParts['after']
            ];
            $adapted['section_classes'] = 'td_hero td_style_2 td_type_1 position-relative';
            $adapted['button'] = [
                'text' => $data['primary_btn']['text'] ?? 'Get Started',
                'url' => $data['primary_btn']['link'] ?? '#',
                'icon' => 'arrow-right'
            ];
            $adapted['students'] = [
                'avatars' => [
                    'assets/img/home_2/avatar_1.jpeg',
                    'assets/img/home_2/avatar_2.jpeg',
                    'assets/img/home_2/avatar_3.jpeg',
                    'assets/img/home_2/avatar_4.jpeg'
                ],
                'count' => '10K+',
                'label' => 'Active Students'
            ];
            $adapted['images_left'] = [
                ['src' => 'assets/img/home_2/hero_img_1.jpg', 'class' => 'td_hero_img_1'],
                ['src' => 'assets/img/home_2/hero_img_2.jpg', 'class' => 'td_hero_img_2']
            ];
            $adapted['images_right'] = [
                ['src' => 'assets/img/home_2/hero_img_3.jpg', 'class' => 'td_hero_img_3'],
                ['src' => 'assets/img/home_2/hero_img_4.jpg', 'class' => 'td_hero_img_4']
            ];
            $adapted['shapes'] = [
                ['src' => 'assets/img/home_2/hero_shape_1.svg', 'class' => 'td_hero_shape_1'],
                ['src' => 'assets/img/home_2/hero_shape_2.svg', 'class' => 'td_hero_shape_2'],
                ['src' => 'assets/img/home_2/hero_shape_3.svg', 'class' => 'td_hero_shape_3']
            ];
        } else {
            // V1 format - title is a simple string
            $adapted['title'] = $rawTitle;
        }

        return $adapted;
    }

    /**
     * Parse title with <span> tags into before/highlight/after parts
     */
    protected static function parseTitleWithSpan(string $title): array
    {
        // Match pattern like "Your Amazing <span>Title</span> Here"
        if (preg_match('/^(.*?)<span>(.*?)<\/span>(.*)$/s', $title, $matches)) {
            return [
                'before' => trim($matches[1]),
                'highlight' => trim($matches[2]),
                'after' => trim($matches[3])
            ];
        }

        // If no span tag, put everything in "before"
        return [
            'before' => $title,
            'highlight' => '',
            'after' => ''
        ];
    }

    /**
     * Adapt categories section data
     */
    protected static function adaptCategories(array $data, string $version = 'v1'): array
    {
        return [
            'heading' => [
                'subtitle' => $data['subtitle'] ?? 'Popular Categories',
                'title' => $data['title'] ?? 'Browse Top Categories',
                'description' => $data['description'] ?? 'Explore our wide range of categories.',
                'delay' => '0.25'
            ],
            'cta' => [
                'text' => $data['btn_text'] ?? 'View All Categories',
                'url' => $data['btn_link'] ?? '#'
            ],
            'items' => $data['items'] ?? [],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'between' => '48',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt about section data
     * Different versions expect different image array structures
     */
    protected static function adaptAbout(array $data, string $version = 'v1'): array
    {
        // V5+ expect numeric array [0, 1], earlier versions expect associative ['main', 'secondary']
        $isNumericImageArray = in_array($version, ['v5', 'v6', 'v7', 'v8']);

        $adapted = [
            'video_url' => $data['video_url'] ?? '',
            'subtitle' => $data['subtitle'] ?? 'About Us',
            'title' => $data['title'] ?? 'Who We Are',
            'description' => $data['description'] ?? 'Add your about content here.',
            'est' => $data['est'] ?? 'Est 2024',
            'programs' => $data['programs'] ?? [],
            'features' => $data['features'] ?? [],
            'tabs' => $data['tabs'] ?? [],
            'shape' => $data['shape'] ?? 'assets/img/home_5/about_shape.svg',
            'button' => [
                'label' => $data['btn_text'] ?? 'Learn More',
                'url' => $data['btn_link'] ?? '#'
            ],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ],
            'animations' => [
                'left' => ['duration' => '1s', 'delay' => '0.25s'],
                'right' => ['duration' => '1s', 'delay' => '0.45s']
            ]
        ];

        // Add images in the appropriate format based on version
        if ($isNumericImageArray) {
            $adapted['images'] = [
                $data['image'] ?? 'assets/img/home_5/about_img_1.jpg',
                $data['image_secondary'] ?? 'assets/img/home_5/about_img_2.jpg'
            ];
        } else {
            $adapted['images'] = [
                'main' => $data['image'] ?? 'assets/img/home_1/about_img_1.jpg',
                'secondary' => $data['image_secondary'] ?? 'assets/img/home_1/about_img_2.jpg'
            ];
        }

        return $adapted;
    }

    /**
     * Adapt testimonial section data
     */
    protected static function adaptTestimonial(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Testimonials',
            'title' => $data['title'] ?? 'What Our Clients Say',
            'items' => $data['items'] ?? [],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt video section data
     */
    protected static function adaptVideo(array $data, string $version = 'v1'): array
    {
        return [
            'background' => $data['background'] ?? '',
            'video_url' => $data['video_url'] ?? '',
            'heading' => $data['heading'] ?? '',
            'contact' => [
                'left' => [
                    'label' => $data['contact_left_label'] ?? '',
                    'text' => $data['contact_left_text'] ?? '',
                    'link' => $data['contact_left_link'] ?? ''
                ],
                'middle_text' => $data['contact_middle'] ?? 'OR',
                'right' => [
                    'label' => $data['contact_right_label'] ?? '',
                    'text' => $data['contact_right_text'] ?? '',
                    'link' => $data['contact_right_link'] ?? ''
                ]
            ],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt features section data
     */
    protected static function adaptFeatures(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Our Features',
            'title' => $data['title'] ?? 'What We Offer',
            'items' => $data['items'] ?? [],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt blog section data
     */
    protected static function adaptBlog(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Latest News',
            'title' => $data['title'] ?? 'From Our Blog',
            'posts' => $data['posts'] ?? [],
            'button' => [
                'label' => $data['btn_text'] ?? 'View All Posts',
                'url' => $data['btn_link'] ?? '#'
            ],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt campus section data
     */
    protected static function adaptCampus(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Our Campus',
            'title' => $data['title'] ?? 'Campus Life',
            'items' => $data['items'] ?? [],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt courses section data
     */
    protected static function adaptCourses(array $data, string $version = 'v1'): array
    {
        return [
            'heading' => [
                'subtitle' => $data['subtitle'] ?? 'Our Courses',
                'title' => $data['title'] ?? 'Popular Courses',
                'delay' => '0.25'
            ],
            'subtitle' => $data['subtitle'] ?? 'Our Courses',
            'title' => $data['title'] ?? 'Popular Courses',
            'courses' => $data['courses'] ?? [],
            'tabs' => $data['tabs'] ?? [],
            'button' => [
                'label' => $data['btn_text'] ?? 'View All Courses',
                'url' => $data['btn_link'] ?? '#'
            ],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'between' => '48',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt department section data
     */
    protected static function adaptDepartment(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Departments',
            'title' => $data['title'] ?? 'Our Departments',
            'departments' => $data['departments'] ?? [],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Adapt event section data
     */
    protected static function adaptEvent(array $data, string $version = 'v1'): array
    {
        return [
            'subtitle' => $data['subtitle'] ?? 'Events',
            'title' => $data['title'] ?? 'Upcoming Events',
            'events' => $data['events'] ?? [],
            'button' => [
                'label' => $data['btn_text'] ?? 'View All Events',
                'url' => $data['btn_link'] ?? '#'
            ],
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ]
        ];
    }

    /**
     * Default adaptation for unknown sections
     */
    protected static function adaptDefault(string $sectionName, array $data): array
    {
        return array_merge([
            'subtitle' => '',
            'title' => '',
            'description' => '',
            'spacing' => [
                'top' => '112',
                'top_lg' => '75',
                'bottom' => '120',
                'bottom_lg' => '80'
            ],
            'animations' => [
                'duration' => '0.9s',
                'delay' => '0.25s'
            ]
        ], $data);
    }
}
