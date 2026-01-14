# Page Builder Sections - Complete Guide

## Overview
This guide documents all the new editable section partials created for the page builder system. All sections follow the same architecture pattern and are auto-discovered by the PageBuilderController.

## Section Architecture Pattern

Every section partial follows this structure:

```blade
{{-- Section Comment --}}
@php
    // Extract data with fallback defaults
    $variable = $data['key'] ?? 'default value';
@endphp

<section class="td_section_name td_style_1" style="{{ $styles ?? '' }}">
    <!-- Section content using Bootstrap grid & existing CSS -->
</section>

<style>
/* Scoped CSS styles using CSS variables */
</style>

<script>
// Optional JavaScript for interactivity
</script>
```

### Key Principles:
1. **Data from `$data` array** - All content comes from `$data['key']` with fallback defaults
2. **Inline styles** - CSS included in the same file for portability
3. **CSS variables** - Use `--td-*` prefix for theming (e.g., `--td-accent-color`, `--td-primary-color`)
4. **Bootstrap grid** - Leverage existing Bootstrap 5 classes
5. **Responsive design** - Media queries for mobile/tablet/desktop
6. **Animations** - WOW.js animations with `wow fadeInUp` classes
7. **Placeholders** - Empty state with skeleton loaders when no data

## New Sections Created

### 1. Features Grid V1 (`features-grid-v1.blade.php`)
**Purpose:** Display features/benefits with icons in a grid layout

**Data Structure:**
```php
[
    'subtitle' => 'WHY CHOOSE US',
    'title' => 'Our Amazing Features',
    'description' => 'Discover what makes us stand out',
    'columns' => 3, // 2, 3, or 4 columns
    'style' => 'icon-top', // icon-top, icon-left, minimal
    'features' => [
        [
            'icon' => 'fa-graduation-cap', // FontAwesome class or SVG path
            'title' => 'Feature Title',
            'description' => 'Feature description text',
            'link' => '/feature-page' // Optional
        ],
        // More features...
    ]
]
```

**Styles:**
- `icon-top` - Icon above text (centered)
- `icon-left` - Icon on left side
- `minimal` - Transparent background, no borders

**Usage:**
```json
{
    "type": "features-grid-v1",
    "data": {
        "subtitle": "WHY CHOOSE US",
        "features": [...]
    }
}
```

---

### 2. Newsletter CTA (`newsletter-cta.blade.php`)
**Purpose:** Email subscription form with gradient background

**Data Structure:**
```php
[
    'title' => 'Stay Updated with Our Newsletter',
    'description' => 'Subscribe to get the latest news',
    'button_text' => 'Subscribe Now',
    'placeholder_text' => 'Enter your email address',
    'privacy_text' => 'We respect your privacy',
    'background_image' => 'path/to/image.jpg', // Optional
    'style' => 'gradient', // gradient, solid, image
    'discount_text' => 'Get 20% Off' // Optional badge
]
```

**Styles:**
- `gradient` - Gradient background (default)
- `solid` - Solid color background
- `image` - Background image with overlay

**Features:**
- Animated floating shapes
- Glassmorphism form design
- Built-in feature checkmarks
- Privacy text with shield icon

**Form Action:** Posts to `/newsletter/subscribe` (you need to create this route)

---

### 3. Stats Counter (`stats-counter.blade.php`)
**Purpose:** Animated number counters for achievements/statistics

**Data Structure:**
```php
[
    'subtitle' => 'OUR ACHIEVEMENTS',
    'title' => 'Success in Numbers',
    'description' => 'Real results that speak for themselves',
    'columns' => 4, // 2, 3, 4, or 6
    'style' => 'with-icons', // with-icons, minimal, bordered
    'background_style' => 'gradient', // gradient, solid, transparent
    'stats' => [
        [
            'icon' => 'fa-users', // Optional
            'number' => 5000,
            'suffix' => '+', // Optional (e.g., '+', 'K', 'M')
            'title' => 'Happy Students',
            'description' => 'Enrolled worldwide' // Optional
        ],
        // More stats...
    ]
]
```

**Features:**
- Automatic counter animation on scroll
- Intersection Observer for viewport detection
- Smooth counting animation over 2 seconds
- Optional icons per stat
- Gradient or solid backgrounds

**JavaScript:** Includes counter animation script (no external dependencies needed)

---

### 4. Pricing Table (`pricing-table.blade.php`)
**Purpose:** Multi-column pricing plans with feature comparison

**Data Structure:**
```php
[
    'subtitle' => 'PRICING PLANS',
    'title' => 'Choose Your Perfect Plan',
    'description' => 'Select the plan that fits your needs',
    'billing_toggle' => true, // Show monthly/yearly toggle
    'columns' => 3,
    'plans' => [
        [
            'name' => 'Basic Plan',
            'description' => 'Perfect for individuals',
            'icon' => 'fa-rocket', // Optional
            'price' => '29',
            'price_monthly' => '29', // For billing toggle
            'price_yearly' => '290', // For billing toggle
            'currency' => '$',
            'period' => 'month',
            'featured' => false, // Highlight this plan
            'button_text' => 'Get Started',
            'button_link' => '/pricing/basic',
            'features' => [
                ['text' => 'Feature 1', 'included' => true],
                ['text' => 'Feature 2', 'included' => true],
                ['text' => 'Feature 3', 'included' => false],
                // Or simple array: ['Feature 1', 'Feature 2', ...]
            ]
        ],
        // More plans...
    ]
]
```

**Features:**
- Monthly/yearly billing toggle
- Featured plan highlighting with badge
- Checkmarks for included features, X for excluded
- Animated hover effects
- Responsive multi-column layout

**JavaScript:** Includes billing toggle script

---

### 5. Brand Logos (`brand-logos.blade.php`)
**Purpose:** Display partner/client logos in a grid or animated ticker

**Data Structure:**
```php
[
    'subtitle' => 'OUR PARTNERS',
    'title' => 'Trusted by Leading Brands',
    'description' => 'Join thousands of satisfied clients',
    'columns' => 6, // 4, 5, or 6
    'style' => 'grayscale', // grayscale, color, bordered
    'animated' => true, // Enable ticker animation for many logos
    'logos' => [
        [
            'image' => 'path/to/logo.png',
            'name' => 'Brand Name',
            'link' => 'https://brand.com' // Optional
        ],
        // More logos...
    ]
]
```

**Styles:**
- `grayscale` - Black & white logos, color on hover
- `color` - Full color logos with opacity
- `bordered` - Logos in bordered cards

**Features:**
- Automatic ticker animation if > 6 logos
- Infinite loop scroll
- Pause on hover
- Grayscale to color transition

---

### 6. Timeline (`timeline.blade.php`)
**Purpose:** Display history, process, or journey milestones

**Data Structure:**
```php
[
    'subtitle' => 'OUR JOURNEY',
    'title' => 'Our Story Through the Years',
    'description' => 'Milestones that shaped who we are',
    'style' => 'vertical', // vertical, horizontal, zigzag
    'show_year' => true,
    'items' => [
        [
            'year' => '2020',
            'title' => 'Company Founded',
            'subtitle' => 'The Beginning', // Optional
            'description' => 'Started with a vision to change education',
            'icon' => 'fa-flag', // Optional
            'image' => 'path/to/image.jpg', // Optional
            'link' => '/about/history' // Optional
        ],
        // More milestones...
    ]
]
```

**Styles:**
- `vertical` - Alternating left/right layout
- `horizontal` - Horizontal scroll timeline
- `zigzag` - Centered zigzag pattern

**Features:**
- Vertical center line with animated dots
- Year badges with gradient
- Optional images per milestone
- Responsive mobile layout (single column)

---

## How Sections are Auto-Discovered

The `PageBuilderController::discoverSectionBladeFiles()` method automatically:

1. Scans `resources/views/partials/page-builder/` directory
2. Registers any `.blade.php` file as a section
3. Extracts section type from filename (e.g., `hero-v2.blade.php` → `hero-v2`)
4. Assigns default fields: title, subtitle, description
5. Categorizes based on prefix (hero → Hero, testimonial → Testimonial, etc.)

### Section Categories:
- **Hero** - `hero-*` files
- **About** - `about-*` files
- **Testimonial** - `testimonial-*` files
- **Team** - `team-*` files
- **Features** - `features-*` files
- **Pricing** - `pricing-*` files
- **Timeline** - `timeline-*` files
- **Brand** - `brand-*` files
- **Newsletter** - `newsletter-*` files
- **Stats** - `stats-*` files
- **Other** - Everything else

## Using Sections in Custom Pages

### Option 1: Page Builder UI (Admin Panel)
1. Go to Admin → Page Builder
2. Click "Add Section"
3. Select from Section Library
4. Edit fields in the UI
5. Save page

### Option 2: Direct JSON Editing

Edit `storage/app/content/custom-pages/{slug}.json`:

```json
{
    "id": "unique-id",
    "title": "My Page",
    "slug": "my-page",
    "status": "published",
    "sections": [
        {
            "id": "section-unique-id",
            "type": "features-grid-v1",
            "visible": true,
            "data": {
                "subtitle": "WHY CHOOSE US",
                "title": "Our Features",
                "columns": 3,
                "features": [
                    {
                        "icon": "fa-graduation-cap",
                        "title": "Expert Teachers",
                        "description": "Learn from the best"
                    }
                ]
            },
            "styles": {
                "background_color": "#f8fafc",
                "padding_top": "60",
                "padding_bottom": "60"
            }
        }
    ]
}
```

## CSS Variables for Theming

All sections use these CSS variables (define in your main CSS):

```css
:root {
    --td-primary-color: #2563eb;
    --td-secondary-color: #7c3aed;
    --td-accent-color: #f59e0b;
    --td-heading-color: #1e293b;
    --td-body-color: #475569;
    --td-light-bg: #f8fafc;
    --td-success-color: #10b981;
    --td-danger-color: #ef4444;
}
```

## Existing Sections

Your page builder already has these sections:

### Hero Sections:
- `hero-v1.blade.php` - Standard hero with buttons
- `hero-v2.blade.php` - Alternative hero layout
- `hero-standard.blade.php` - Basic hero
- `hero-slider.blade.php` - Hero slider/carousel

### About Sections:
- `about-v1.blade.php` - About with images + video
- `about-v2.blade.php` - Simple about with single image
- `about-standard.blade.php` - Basic about section

### Testimonial Sections:
- `testimonial-v1.blade.php` - Testimonial slider
- `testimonial-v2.blade.php` - Testimonial grid
- `testimonial-slider.blade.php` - Carousel testimonials

### Content Sections:
- `blog-v1.blade.php` - Blog posts listing
- `campus-v1.blade.php` - Campus showcase
- `video-v1.blade.php` - Video embed section
- `contact-form.blade.php` - Contact form
- `faq-accordion.blade.php` - FAQ accordion
- `department-listing.blade.php` - Department grid (now editable!)

### Utility Sections:
- `features-grid.blade.php` - Features showcase
- `text-block.blade.php` - Rich text content
- `image-text.blade.php` - Image with text
- `cta-standard.blade.php` - Call to action
- `spacer.blade.php` - Spacing element
- `divider.blade.php` - Visual divider
- `team-grid.blade.php` - Team members grid
- `gallery-grid.blade.php` - Image gallery

## Department Section (Now Editable!)

The department section has been upgraded to be fully editable:

**File:** `partials/page-builder/department-listing.blade.php`

**Data Structure:**
```json
{
    "type": "department-listing",
    "data": {
        "subtitle": "DEPARTMENTS",
        "title": "Popular Departments",
        "description": "Explore our academic departments",
        "display_mode": "auto",
        "department_count": 8,
        "selected_departments": []
    }
}
```

**Display Modes:**
- `auto` - Shows first N departments from API
- `manual` - Shows specific selected departments

**API Integration:**
- Fetches from `DepartmentSyncService::getVisibleDepartments()`
- Pulls data from: https://leadapiv4.gocrmlive.com/metadata/GetBrandSchools
- Each department has: school_name, endpoint, icon

## Testing Your Custom Page

Your test page at http://127.0.0.1:8001/testerrrr should now work!

The page has:
1. Hero V1 section
2. Department listing (8 departments)
3. Department listing (4 departments)

All sections should render properly now that `partials/page-builder/department-listing.blade.php` exists.

## Creating New Sections

To create a new section:

1. **Create blade file** in `resources/views/partials/page-builder/`
   - Name it descriptively: `{type}-{variant}.blade.php`
   - Example: `gallery-masonry.blade.php`, `testimonial-v3.blade.php`

2. **Follow the pattern:**
```blade
{{-- Section Description --}}
@php
    $variable = $data['key'] ?? 'default';
@endphp

<section class="td_section_name" style="{{ $styles ?? '' }}">
    <div class="container">
        <!-- Your content -->
    </div>
</section>

<style>
/* Your styles */
</style>
```

3. **Use existing CSS classes** from your theme:
   - `td_fs_*` - Font sizes (td_fs_16, td_fs_24, etc.)
   - `td_mb_*` - Margin bottom (td_mb_10, td_mb_20, etc.)
   - `td_height_*` - Height spacers (td_height_50, etc.)
   - `td_accent_color` - Accent color
   - `td_white_color` - White text
   - `wow fadeInUp` - Animation classes

4. **It will auto-appear** in the section library on next page load

## Troubleshooting

### Section not showing on frontend:
1. Check if blade file exists in `resources/views/partials/page-builder/`
2. Check section `type` matches filename (without `.blade.php`)
3. Check `visible` is `true` in JSON
4. Clear Laravel cache: `php artisan cache:clear && php artisan view:clear`

### Section not in library:
1. Check filename ends with `.blade.php`
2. Refresh the page builder admin page
3. Check file permissions

### Data not showing:
1. Check `$data['key']` matches JSON structure
2. Ensure fallback defaults are provided
3. Check for typos in array keys

## Best Practices

1. **Always provide defaults** - Every `$data` access should have `?? 'default'`
2. **Use CSS variables** - Makes theming easy
3. **Include placeholders** - Show skeleton when `@empty`
4. **Make it responsive** - Mobile-first design
5. **Add animations** - Use WOW.js classes for smooth reveals
6. **Keep styles scoped** - Prefix classes with section name
7. **Handle empty states** - Provide helpful placeholders
8. **Document data structure** - Comment the expected `$data` format

## Next Steps

1. **Create more variations** - Make v2, v3 versions of popular sections
2. **Add to section library** - Define custom fields in PageBuilderController
3. **Create preview images** - Add preview thumbnails for section picker
4. **Build reusable components** - Extract common patterns into includes
5. **Add field validation** - Validate data in controller before saving

---

## Summary

You now have **6 brand new section partials** ready to use:

✅ Features Grid V1 - Icon-based features showcase
✅ Newsletter CTA - Email subscription with gradient
✅ Stats Counter - Animated number counters
✅ Pricing Table - Multi-column pricing plans
✅ Brand Logos - Partner/client logo grid
✅ Timeline - History/journey milestones

Plus the **upgraded Department Listing** section that's now fully editable!

All sections:
- Follow your existing architecture
- Use Bootstrap + existing CSS
- Are fully responsive
- Include animations
- Support multiple style variations
- Have placeholder states
- Auto-appear in section library

Your custom page at `/testerrrr` should now display properly with all sections rendering correctly.
