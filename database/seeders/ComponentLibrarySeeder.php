<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ComponentLibrary;

class ComponentLibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $components = [
            [
                'name' => 'Featured Programs',
                'slug' => 'featured-programs',
                'category' => 'sections',
                'component_path' => 'partials.page-builder.featured-programs',
                'description' => 'Showcase featured degree programs in a carousel format',
                'default_settings' => json_encode([
                    'subtitle' => 'FEATURED PROGRAMS',
                    'title' => 'Featured Programs at {brand_name}',
                    'description' => 'Explore our most popular degree programs',
                    'view_all_text' => 'View All Programs',
                    'view_all_url' => '/{department_slug}/academics',
                    'show_price' => true,
                    'show_duration' => true
                ]),
                'editable_fields' => json_encode([
                    'subtitle' => ['type' => 'text', 'label' => 'Subtitle'],
                    'title' => ['type' => 'text', 'label' => 'Title', 'help' => 'Use {brand_name} for site name'],
                    'description' => ['type' => 'textarea', 'label' => 'Description'],
                    'view_all_text' => ['type' => 'text', 'label' => 'Button Text'],
                    'view_all_url' => ['type' => 'text', 'label' => 'Button URL'],
                    'show_price' => ['type' => 'toggle', 'label' => 'Show Price'],
                    'show_duration' => ['type' => 'toggle', 'label' => 'Show Duration']
                ]),
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Testimonials V1',
                'slug' => 'testimonials-v1',
                'category' => 'sections',
                'component_path' => 'partials.page-builder.testimonial-v1',
                'description' => 'Display testimonials in a slider format',
                'default_settings' => json_encode([
                    'subtitle' => 'SUCCESS STORIES',
                    'title' => 'What Our Students Say',
                    'items' => []
                ]),
                'editable_fields' => json_encode([
                    'subtitle' => ['type' => 'text', 'label' => 'Subtitle'],
                    'title' => ['type' => 'text', 'label' => 'Title'],
                    'items' => [
                        'type' => 'repeater',
                        'label' => 'Testimonials',
                        'fields' => [
                            'name' => ['type' => 'text', 'label' => 'Name'],
                            'designation' => ['type' => 'text', 'label' => 'Designation'],
                            'text' => ['type' => 'textarea', 'label' => 'Testimonial'],
                            'rating' => ['type' => 'number', 'label' => 'Rating (1-5)', 'min' => 1, 'max' => 5],
                            'avatar' => ['type' => 'image', 'label' => 'Avatar']
                        ]
                    ]
                ]),
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Testimonials V2',
                'slug' => 'testimonials-v2',
                'category' => 'sections',
                'component_path' => 'partials.page-builder.testimonial-v2',
                'description' => 'Display testimonials in a grid format',
                'default_settings' => json_encode([
                    'subtitle' => 'SUCCESS STORIES',
                    'title' => 'What Our Students Say',
                    'items' => []
                ]),
                'editable_fields' => json_encode([
                    'subtitle' => ['type' => 'text', 'label' => 'Subtitle'],
                    'title' => ['type' => 'text', 'label' => 'Title'],
                    'items' => [
                        'type' => 'repeater',
                        'label' => 'Testimonials',
                        'fields' => [
                            'name' => ['type' => 'text', 'label' => 'Name'],
                            'designation' => ['type' => 'text', 'label' => 'Designation'],
                            'text' => ['type' => 'textarea', 'label' => 'Testimonial'],
                            'rating' => ['type' => 'number', 'label' => 'Rating (1-5)', 'min' => 1, 'max' => 5],
                            'avatar' => ['type' => 'image', 'label' => 'Avatar']
                        ]
                    ]
                ]),
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Hero Section V1',
                'slug' => 'hero-v1',
                'category' => 'sections',
                'component_path' => 'partials.page-builder.hero-v1',
                'description' => 'Main hero section with title, subtitle and CTA',
                'default_settings' => json_encode([
                    'title' => 'Welcome to {brand_name}',
                    'subtitle' => 'Your Journey Starts Here',
                    'description' => 'Discover excellence in education',
                    'cta_text' => 'Get Started',
                    'cta_url' => '/apply',
                    'background_type' => 'gradient'
                ]),
                'editable_fields' => json_encode([
                    'title' => ['type' => 'text', 'label' => 'Title'],
                    'subtitle' => ['type' => 'text', 'label' => 'Subtitle'],
                    'description' => ['type' => 'textarea', 'label' => 'Description'],
                    'cta_text' => ['type' => 'text', 'label' => 'Button Text'],
                    'cta_url' => ['type' => 'text', 'label' => 'Button URL'],
                    'background_type' => ['type' => 'select', 'label' => 'Background Type', 'options' => ['solid', 'gradient', 'image']]
                ]),
                'is_active' => true,
                'sort_order' => 0
            ]
        ];

        foreach ($components as $component) {
            ComponentLibrary::create($component);
        }
    }
}
