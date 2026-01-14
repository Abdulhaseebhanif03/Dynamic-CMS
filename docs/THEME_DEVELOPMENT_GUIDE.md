# Theme Development Guide

## Overview

This guide explains how to create theme packages for the EduCVE platform. Themes can be created by developers or AI assistants and imported by admins without any coding required.

## Theme Package Structure

A theme package is a ZIP file containing the following structure:

```
my-theme/
├── theme.json              # Theme metadata and configuration
├── assets.json             # Colors, fonts, and branding
├── sections.json           # Section templates (HTML, CSS, JS)
├── sample-data/
│   └── pages/
│       ├── home.json       # Home page sections and data
│       ├── about.json      # About page (optional)
│       └── contact.json    # Contact page (optional)
├── assets/
│   ├── css/
│   │   └── theme.css       # Additional theme CSS (optional)
│   ├── js/
│   │   └── theme.js        # Additional theme JS (optional)
│   └── images/
│       └── ...             # Theme images
└── preview.jpg             # Theme preview image (1200x800px)
```

## File Specifications

### 1. theme.json

Contains theme metadata:

```json
{
    "name": "My Awesome Theme",
    "slug": "my-awesome-theme",
    "description": "A beautiful theme for education websites",
    "version": "1.0.0",
    "author": "Your Name",
    "company": "Your Company",
    "preview_image": "/assets/themes/my-awesome-theme/preview.jpg",
    "home_version": "home-v1",
    "header_version": "header-v1",
    "footer_version": "footer-v1",
    "is_system": false,
    "is_imported": true
}
```

### 2. assets.json

Defines theme colors, fonts, and branding:

```json
{
    "colors": {
        "primary": "#2563eb",
        "secondary": "#7c3aed",
        "accent": "#f59e0b",
        "success": "#10b981",
        "danger": "#ef4444",
        "dark": "#1e293b",
        "light": "#f8fafc"
    },
    "fonts": {
        "heading": "Poppins",
        "body": "Inter"
    },
    "brand": {
        "company_name": "My Company",
        "tagline": "Education Made Easy",
        "logo": "/assets/themes/my-awesome-theme/images/logo.png"
    }
}
```

### 3. sections.json (THE KEY FILE!)

This is the most important file. It contains HTML templates for each section type. The admin imports the theme, and sections render automatically without any blade files.

```json
{
    "hero": {
        "name": "Hero Section",
        "description": "Main banner with title and CTA",
        "defaults": {
            "title": "Welcome to Our Platform",
            "subtitle": "The best place to learn",
            "button_text": "Get Started",
            "button_link": "/signup"
        },
        "html": "<section class=\"hero-section\" style=\"background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 100px 0; color: white;\">\n    <div class=\"container\">\n        <h1 class=\"display-3 fw-bold\">{{title}}</h1>\n        <p class=\"lead\">{{subtitle}}</p>\n        {{#if button_text}}\n        <a href=\"{{button_link}}\" class=\"btn btn-light btn-lg\">{{button_text}}</a>\n        {{/if}}\n    </div>\n</section>",
        "css": ".hero-section h1 { animation: fadeInUp 0.8s ease; }\n@keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }",
        "js": ""
    },
    "features": {
        "name": "Features Section",
        "description": "Grid of feature cards",
        "defaults": {
            "title": "Our Features",
            "features": []
        },
        "html": "<section class=\"features-section py-5\">\n    <div class=\"container\">\n        <h2 class=\"text-center mb-5\">{{title}}</h2>\n        <div class=\"row g-4\">\n            {{#each features}}\n            <div class=\"col-md-4\">\n                <div class=\"feature-card p-4 bg-white rounded shadow-sm h-100\">\n                    <i class=\"{{icon}} fa-2x text-primary mb-3\"></i>\n                    <h5>{{name}}</h5>\n                    <p class=\"text-muted\">{{description}}</p>\n                </div>\n            </div>\n            {{/each}}\n        </div>\n    </div>\n</section>",
        "css": ".feature-card { transition: transform 0.3s; } .feature-card:hover { transform: translateY(-5px); }",
        "js": ""
    }
}
```

## Template Syntax

The template engine supports the following syntax:

### Variables
- `{{variable}}` - Output escaped value
- `{{{variable}}}` - Output raw HTML (unescaped)
- `{{variable|default:fallback}}` - Output with fallback value

### Conditionals
```html
{{#if show_button}}
    <button>Click Me</button>
{{/if}}

{{#if has_items}}
    <p>Has items</p>
{{else}}
    <p>No items</p>
{{/if}}

{{#unless is_hidden}}
    <p>This is visible</p>
{{/unless}}
```

### Loops
```html
{{#each items}}
    <div class="item">
        <h3>{{name}}</h3>
        <p>{{description}}</p>
        {{#if @first}}<span class="badge">First!</span>{{/if}}
        {{#if @last}}<span class="badge">Last!</span>{{/if}}
    </div>
{{/each}}
```

### Nested Properties
```html
{{user.name}}
{{settings.theme.color}}
```

## Sample Data (sample-data/pages/home.json)

This file defines what sections appear on the home page and their data:

```json
{
    "title": "Home Page",
    "slug": "home",
    "sections": [
        {
            "type": "hero",
            "order": 1,
            "data": {
                "title": "Welcome to <span style='color: #f59e0b'>Our Platform</span>",
                "subtitle": "Learn anything, anywhere, anytime",
                "button_text": "Start Learning",
                "button_link": "/courses"
            }
        },
        {
            "type": "features",
            "order": 2,
            "data": {
                "title": "Why Choose Us",
                "features": [
                    {
                        "icon": "fas fa-graduation-cap",
                        "name": "Expert Instructors",
                        "description": "Learn from industry professionals"
                    },
                    {
                        "icon": "fas fa-clock",
                        "name": "Flexible Learning",
                        "description": "Study at your own pace"
                    },
                    {
                        "icon": "fas fa-certificate",
                        "name": "Certificates",
                        "description": "Earn recognized credentials"
                    }
                ]
            }
        }
    ]
}
```

## CSS Variables

Your theme automatically has access to CSS variables from `assets.json`:

```css
/* These are automatically generated */
:root {
    --primary-color: #2563eb;
    --secondary-color: #7c3aed;
    --accent-color: #f59e0b;
    --font-heading: Poppins;
    --font-body: Inter;
}

/* Use them in your templates */
.my-section {
    background: var(--primary-color);
    font-family: var(--font-body);
}
```

## Complete Theme Example

Here's a minimal but complete theme package:

### theme.json
```json
{
    "name": "Simple Education Theme",
    "slug": "simple-education",
    "description": "A clean, minimal theme for education",
    "version": "1.0.0",
    "author": "AI Developer",
    "is_imported": true
}
```

### assets.json
```json
{
    "colors": {
        "primary": "#4f46e5",
        "secondary": "#10b981",
        "accent": "#f59e0b"
    }
}
```

### sections.json
```json
{
    "hero": {
        "name": "Hero",
        "html": "<section style=\"background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 80px 0; text-align: center; color: white;\"><div class=\"container\"><h1 style=\"font-size: 3rem; margin-bottom: 1rem;\">{{title}}</h1><p style=\"font-size: 1.25rem; opacity: 0.9;\">{{subtitle}}</p>{{#if button_text}}<a href=\"{{button_link}}\" style=\"display: inline-block; margin-top: 2rem; padding: 15px 40px; background: white; color: var(--primary-color); text-decoration: none; border-radius: 50px; font-weight: 600;\">{{button_text}}</a>{{/if}}</div></section>",
        "defaults": {"title": "Welcome", "subtitle": "Start your journey"}
    },
    "features": {
        "name": "Features",
        "html": "<section style=\"padding: 80px 0;\"><div class=\"container\"><h2 style=\"text-align: center; margin-bottom: 50px;\">{{title}}</h2><div class=\"row\">{{#each features}}<div class=\"col-md-4\" style=\"text-align: center; padding: 30px;\"><i class=\"{{icon}}\" style=\"font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;\"></i><h4>{{name}}</h4><p style=\"color: #666;\">{{description}}</p></div>{{/each}}</div></div></section>",
        "defaults": {"title": "Features", "features": []}
    },
    "cta": {
        "name": "Call to Action",
        "html": "<section style=\"background: var(--accent-color); padding: 60px 0; text-align: center;\"><div class=\"container\"><h2 style=\"color: white; margin-bottom: 20px;\">{{title}}</h2><a href=\"{{button_link}}\" style=\"display: inline-block; padding: 15px 40px; background: white; color: var(--accent-color); text-decoration: none; border-radius: 50px; font-weight: 600;\">{{button_text}}</a></div></section>",
        "defaults": {"title": "Ready to Start?", "button_text": "Sign Up Now", "button_link": "/signup"}
    }
}
```

### sample-data/pages/home.json
```json
{
    "title": "Home",
    "sections": [
        {"type": "hero", "order": 1, "data": {"title": "Learn Without Limits", "subtitle": "Access 1000+ courses from expert instructors", "button_text": "Explore Courses", "button_link": "/courses"}},
        {"type": "features", "order": 2, "data": {"title": "Why Students Love Us", "features": [{"icon": "fas fa-laptop", "name": "Online Learning", "description": "Study from anywhere"},{"icon": "fas fa-users", "name": "Community", "description": "Join 50k+ learners"},{"icon": "fas fa-award", "name": "Certificates", "description": "Earn credentials"}]}},
        {"type": "cta", "order": 3, "data": {"title": "Start Your Learning Journey Today", "button_text": "Get Started Free"}}
    ]
}
```

## Import Process

1. Create your theme following this guide
2. ZIP the folder
3. Go to Admin > Theme Import
4. Upload the ZIP file
5. Click "Install Theme"
6. Go to Theme Manager
7. Activate your theme
8. Done! No coding required.

## Tips for AI/Developers

1. **Keep HTML inline** - Put all HTML in the `sections.json` file
2. **Use CSS variables** - Reference `var(--primary-color)` etc.
3. **Include defaults** - Always provide sensible default values
4. **Test locally** - Ensure JSON is valid before packaging
5. **Optimize images** - Compress images for faster loading
6. **Mobile-first** - Add responsive styles in the CSS field

## Validation

Before packaging, validate your JSON files:
- Use a JSON validator (jsonlint.com)
- Ensure all required files exist
- Check image paths are correct
- Test template syntax

## Support

For questions or issues, contact the platform administrator or refer to the main documentation.
