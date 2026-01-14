# Department Template System - Complete Usage Guide

## ✅ System Now Active!

The department template system is now **fully integrated** and working! All department pages will automatically use the template system if a template exists.

---

## 🔄 How It Works Now

### **Automatic Template Detection**

```
User visits: /Law-Legal-Studies
    ↓
CustomPageController::show('Law-Legal-Studies')
    ↓
Checks: Is this a department?
    ↓
YES! Forward to DepartmentController::show()
    ↓
Load department data from API
    ↓
Check: Does template exist?
    storage/app/content/department-templates/go-crm-live.json
    ↓
YES! Template exists
    ↓
Use renderWithTemplate() method
    ↓
Replace variables: {department_name}, {department_description}, {department_slug}
    ↓
Render: pages.department-custom view
    ↓
Display all sections dynamically!
```

### **If No Template Exists**

```
No template found
    ↓
Fall back to legacy department page
    ↓
Use hardcoded H1-H6 mapping
    ↓
Render: pages.department view
```

---

## 📁 Files Structure

```
storage/app/content/
└── department-templates/
    └── go-crm-live.json  ← Template for all GO CRM departments

app/Http/Controllers/
├── DepartmentController.php  ← Now checks for templates
└── CustomPageController.php  ← Routes to DepartmentController

resources/views/pages/
├── department.blade.php         ← Legacy view (fallback)
└── department-custom.blade.php  ← New template-based view
```

---

## 🎨 Template Structure

### `go-crm-live.json`

```json
{
    "api_slug": "go-crm-live",
    "meta": {
        "title": "{department_name} - Educve Portal",
        "description": "Explore programs at {department_name}"
    },
    "sections": [
        {
            "id": "hero-section-1",
            "type": "hero-v1",
            "visible": true,
            "data": {
                "title": "{department_name}",
                "description": "{department_description}",
                "cta_buttons": [...]
            },
            "styles": {
                "padding_top": "80",
                "padding_bottom": "80"
            }
        },
        {
            "id": "about-section-1",
            "type": "about-v1",
            "visible": true,
            "data": {
                "title": "About {department_name}",
                "description": "{department_description}"
            }
        },
        {
            "id": "features-section-1",
            "type": "features-grid-v1",
            "visible": true,
            "data": {
                "title": "Benefits of Studying {department_name}",
                "features": [...]
            }
        },
        {
            "id": "stats-section-1",
            "type": "stats-counter",
            "visible": true,
            "data": {
                "stats": [...]
            }
        },
        {
            "id": "testimonial-section-1",
            "type": "testimonial-v1",
            "visible": true,
            "data": {
                "testimonials": [...]
            }
        },
        {
            "id": "cta-section-1",
            "type": "cta-v1",
            "visible": true,
            "data": {
                "title": "Ready to Start Your Journey in {department_name}?"
            }
        }
    ]
}
```

---

## 🔧 Template Variables

### Available Variables:

| Variable | Replaced With | Example |
|----------|--------------|---------|
| `{department_name}` | `$department['school_name']` | "Law and Legal Studies" |
| `{department_description}` | `$department['h2_description']` | "The College of Law & Legal Studies is committed..." |
| `{department_slug}` | `$department['endpoint']` | "Law-Legal-Studies" |

### Usage in Template:

```json
{
    "data": {
        "title": "{department_name}",
        "description": "Welcome to the {department_name} department. {department_description}"
    }
}
```

### After Replacement:

```
title: "Law and Legal Studies"
description: "Welcome to the Law and Legal Studies department. The College of Law & Legal Studies is committed..."
```

---

## 🎯 Available Section Types

You can use these section types in your template:

### From Page Builder:
- `hero-v1`, `hero-v2`
- `about-v1`, `about-v2`
- `features-grid-v1`
- `newsletter-cta`
- `stats-counter`
- `pricing-table`
- `brand-logos`
- `timeline`
- `testimonial-v1`, `testimonial-v2`
- `cta-v1`
- `contact-v1`
- `faq-v1`

### Department-Specific:
- `department-listing` (shows list of departments)

---

## 📝 How to Edit Template

### Option 1: Via Admin Panel (Visual Editor - Coming Soon)

1. Go to: http://127.0.0.1:8001/admin/page-builder
2. Find "API Department Templates"
3. Click "Edit Template" on GO CRM Live
4. Add/edit/remove sections visually
5. Save template

**Note:** Visual editor UI not yet implemented. Currently shows information page.

### Option 2: Directly Edit JSON File

1. Open: `storage/app/content/department-templates/go-crm-live.json`
2. Modify sections as needed
3. Save file
4. Clear cache: `php artisan cache:clear`
5. Visit any department page to see changes

---

## 🧪 Testing

### Test with Law & Legal Studies Department:

1. **Visit:** http://127.0.0.1:8001/Law-Legal-Studies

2. **Expected Behavior:**
   - ✅ Hero section with "Law and Legal Studies" title
   - ✅ About section with department description
   - ✅ Features grid with 6 benefits
   - ✅ Stats counter with numbers
   - ✅ Testimonials carousel
   - ✅ CTA section

3. **Check Variables Replaced:**
   - Title should say "Law and Legal Studies" (not "{department_name}")
   - Description should have full text (not "{department_description}")

### Test Multiple Departments:

All these should work with the same template:
- http://127.0.0.1:8001/Business-Management
- http://127.0.0.1:8001/Education
- http://127.0.0.1:8001/Nursing
- http://127.0.0.1:8001/Engineering
- ... (all 16 departments)

---

## 🔨 Customization Examples

### Example 1: Add a Programs Section

```json
{
    "id": "programs-section",
    "type": "pricing-table",
    "visible": true,
    "data": {
        "subtitle": "PROGRAMS",
        "title": "{department_name} Degree Programs",
        "billing_toggle": false,
        "columns": 3,
        "plans": [
            {
                "name": "Bachelor's Degree",
                "description": "4-year undergraduate program",
                "price": "Contact for tuition",
                "features": [
                    "120 credit hours",
                    "Internship opportunities",
                    "Career support",
                    "Flexible schedule"
                ],
                "cta_text": "Learn More",
                "cta_url": "/programs/bachelors",
                "featured": false
            },
            {
                "name": "Master's Degree",
                "description": "Advanced graduate program",
                "price": "Contact for tuition",
                "features": [
                    "36 credit hours",
                    "Research opportunities",
                    "Expert faculty",
                    "Online options"
                ],
                "cta_text": "Learn More",
                "cta_url": "/programs/masters",
                "featured": true
            },
            {
                "name": "Certificate",
                "description": "Specialized training program",
                "price": "Contact for tuition",
                "features": [
                    "15 credit hours",
                    "Fast-track completion",
                    "Industry-focused",
                    "Career advancement"
                ],
                "cta_text": "Learn More",
                "cta_url": "/programs/certificate",
                "featured": false
            }
        ]
    }
}
```

### Example 2: Add Timeline of History

```json
{
    "id": "history-timeline",
    "type": "timeline",
    "visible": true,
    "data": {
        "subtitle": "OUR JOURNEY",
        "title": "{department_name} Through the Years",
        "layout": "vertical",
        "milestones": [
            {
                "year": "1995",
                "title": "Department Founded",
                "description": "Established with a vision to provide quality education in {department_name}",
                "icon": "fa-flag",
                "image": null
            },
            {
                "year": "2005",
                "title": "National Accreditation",
                "description": "Received national accreditation for academic excellence",
                "icon": "fa-certificate",
                "image": null
            },
            {
                "year": "2015",
                "title": "1000+ Alumni",
                "description": "Celebrated milestone of over 1000 successful graduates",
                "icon": "fa-graduation-cap",
                "image": null
            },
            {
                "year": "2024",
                "title": "Innovation Hub Launch",
                "description": "Opened state-of-the-art facilities for hands-on learning",
                "icon": "fa-rocket",
                "image": null
            }
        ]
    }
}
```

### Example 3: Add Faculty Showcase

```json
{
    "id": "faculty-section",
    "type": "team-v1",
    "visible": true,
    "data": {
        "subtitle": "MEET OUR FACULTY",
        "title": "Expert Professors in {department_name}",
        "description": "Learn from industry leaders and renowned academics",
        "members": [
            {
                "name": "Dr. John Smith",
                "position": "Department Chair",
                "image": "assets/img/team/faculty-1.jpg",
                "bio": "PhD in Law with 20+ years of experience",
                "socials": {
                    "email": "john.smith@university.edu",
                    "linkedin": "#"
                }
            },
            {
                "name": "Prof. Sarah Johnson",
                "position": "Associate Professor",
                "image": "assets/img/team/faculty-2.jpg",
                "bio": "Expert in Criminal Law and Ethics",
                "socials": {
                    "email": "sarah.j@university.edu",
                    "linkedin": "#"
                }
            }
        ]
    }
}
```

---

## 🚀 Benefits of Template System

### For Administrators:

✅ **Edit Once, Update All**
- Modify template → All 16 departments update automatically
- No need to edit each department individually

✅ **Consistent Design**
- All departments share the same professional layout
- Brand consistency across entire site

✅ **Easy Maintenance**
- Single source of truth for department pages
- Quick updates and improvements

### For Departments:

✅ **Dynamic Content**
- Each department automatically shows its own name, description
- API data automatically fills in

✅ **Professional Appearance**
- Modern, section-based design
- Responsive and mobile-friendly

### For Developers:

✅ **Flexible Architecture**
- Easy to add new section types
- Template variables support
- Fallback to legacy view if needed

---

## 🔄 Migration Path

### Current Status:

- ✅ Template system fully integrated
- ✅ Automatic template detection
- ✅ Variable replacement working
- ✅ Sample template created
- ✅ Fallback to legacy view

### What Happens Now:

1. **With Template** (New): Uses `department-custom.blade.php` with dynamic sections
2. **Without Template** (Legacy): Uses `department.blade.php` with H1-H6 mapping

### To Switch All Departments to Template:

1. Template already created at: `storage/app/content/department-templates/go-crm-live.json`
2. Visit any department page: Will automatically use template
3. All 16 departments will use the same template
4. Customize template as needed in JSON file

---

## 🐛 Troubleshooting

### Template Not Loading?

**Check:**
1. File exists: `storage/app/content/department-templates/go-crm-live.json`
2. JSON is valid (use JSON validator)
3. `api_slug` matches department's API slug
4. Clear cache: `php artisan cache:clear`

### Variables Not Replacing?

**Check:**
1. Using correct syntax: `{department_name}` (with curly braces)
2. Variable spelled correctly
3. Department data has required fields in JSON

### Section Not Displaying?

**Check:**
1. `visible` is set to `true`
2. Section type exists in partials
3. View path correct: `partials/page-builder/{type}.blade.php`
4. Clear view cache: `php artisan view:clear`

---

## 📖 Related Documentation

- [DEPARTMENT-TEMPLATE-SYSTEM.md](DEPARTMENT-TEMPLATE-SYSTEM.md) - Original system design
- [IMPLEMENTATION-STATUS.md](IMPLEMENTATION-STATUS.md) - Complete implementation status
- [QUICK-START-GUIDE.md](QUICK-START-GUIDE.md) - Quick start guide

---

## ✅ Summary

**Template System is LIVE!**

- 🎯 All department pages automatically check for template
- 🔄 Variables replaced dynamically per department
- 📱 Responsive, modern design
- ⚡ Falls back to legacy view if no template
- 🎨 Easy to customize via JSON

**Test Now:** Visit http://127.0.0.1:8001/Law-Legal-Studies to see it in action!

---

Last Updated: 2026-01-11
Status: ACTIVE & WORKING ✅
