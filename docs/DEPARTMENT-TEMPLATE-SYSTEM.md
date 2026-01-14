# Department Template System - Complete Guide

## Problem Solved

**Issue:** When clicking "Edit Template" button on the department card in the Page Builder index, it redirected to `/admin/page-builder/department/edit` which didn't exist, causing a redirect back to the list.

**Root Cause:** The system tried to edit a page with slug "department", but department management needs a separate template system (not a regular page) that applies to ALL departments from an API.

## Solution Implemented

Created a **dedicated Department Template Management System** that allows editing a single template that applies to all departments from the same API source.

---

## What Was Created

### 1. DepartmentTemplateController (`app/Http/Controllers/Admin/DepartmentTemplateController.php`)

**Purpose:** Manages department templates per API source

**Key Methods:**
- `edit($apiSlug)` - Shows template editor for specific API
- `update($apiSlug)` - Saves template changes
- `addSection($apiSlug)` - Adds new section to template
- `updateSection($apiSlug, $sectionId)` - Updates specific section
- `deleteSection($apiSlug, $sectionId)` - Removes section from template
- `reorderSections($apiSlug)` - Reorders sections

**Data Storage:** `storage/app/content/department-templates/{api-slug}.json`

**Template Structure:**
```json
{
    "api_slug": "go-crm-live-api",
    "meta": {
        "title": "{department_name} - Department",
        "description": "Learn more about our {department_name} department"
    },
    "sections": [
        {
            "id": "section-uuid",
            "type": "hero-v1",
            "visible": true,
            "data": {...},
            "styles": {...}
        }
    ],
    "created_at": "2026-01-10T...",
    "updated_at": "2026-01-10T..."
}
```

**Available Template Variables:**
- `{department_name}` - Dynamically replaced with actual department name
- `{department_description}` - Replaced with department description
- `{department_slug}` - Replaced with department slug/endpoint

### 2. Routes Added (`routes/web.php`)

```php
// Department Template Routes
Route::get('/department-template/{apiSlug}/edit', [DepartmentTemplateController::class, 'edit'])
    ->name('admin.department-template.edit');
Route::match(['put', 'patch', 'post'], '/department-template/{apiSlug}', [DepartmentTemplateController::class, 'update'])
    ->name('admin.department-template.update');
Route::post('/department-template/{apiSlug}/sections/add', [DepartmentTemplateController::class, 'addSection'])
    ->name('admin.department-template.sections.add');
Route::post('/department-template/{apiSlug}/sections/reorder', [DepartmentTemplateController::class, 'reorderSections'])
    ->name('admin.department-template.sections.reorder');
Route::match(['put', 'patch', 'post'], '/department-template/{apiSlug}/sections/{sectionId}', [DepartmentTemplateController::class, 'updateSection'])
    ->name('admin.department-template.sections.update');
Route::delete('/department-template/{apiSlug}/sections/{sectionId}', [DepartmentTemplateController::class, 'deleteSection'])
    ->name('admin.department-template.sections.delete');
```

### 3. Department Template Edit View (`resources/views/admin/department-template/edit.blade.php`)

**Features:**
- Visual section builder (same as Page Builder)
- Template variable helper showing available placeholders
- Info banner explaining template applies to ALL departments
- Save functionality with success/error feedback
- Drag-and-drop section reordering
- Section editor modal
- Live preview capability

**UI Components:**
- Header with API badge showing which API the template is for
- Information banner showing how many departments will be affected
- Template variables guide (`{department_name}`, etc.)
- Sections editor (reuses page builder components)
- Save/Back buttons

### 4. Updated Page Builder Index (`resources/views/admin/page-builder/index.blade.php`)

**Changed:** Line 378

**Before:**
```blade
<a href="{{ route('admin.page-builder.edit', 'department') }}" class="btn-action btn-edit">
```

**After:**
```blade
<a href="{{ route('admin.department-template.edit', $api['slug']) }}" class="btn-action btn-edit">
```

Now the "Edit Template" button correctly links to:
- `/admin/department-template/go-crm-live-api/edit` (for GO CRM API)
- `/admin/department-template/other-api/edit` (for other APIs)

---

## How It Works

### 1. API Registry System

The Page Builder index shows API Department Template cards for each API that has departments:

```php
@foreach($apiRegistries as $api)
    @if(($api['department_count'] ?? 0) > 0)
        <div class="page-card">
            <!-- Shows API name, department count, last sync -->
            <!-- Edit Template button -->
        </div>
    @endif
@endforeach
```

### 2. Template Editing Flow

1. **Admin clicks "Edit Template"** → Routes to `/admin/department-template/{apiSlug}/edit`
2. **Controller loads template** → From `storage/app/content/department-templates/{apiSlug}.json`
3. **Editor displays** → Shows all sections with drag-drop reordering
4. **Admin adds/edits sections** → AJAX calls update JSON file
5. **Admin clicks Save** → Saves complete template to JSON
6. **Departments inherit template** → All departments from that API use the same template

### 3. Template Application

When a department page loads:
1. System identifies which API the department belongs to
2. Loads the template for that API: `storage/app/content/department-templates/{apiSlug}.json`
3. Replaces template variables with actual department data:
   - `{department_name}` → "School of Business"
   - `{department_description}` → "Explore business programs..."
   - `{department_slug}` → "school-of-business"
4. Renders all sections with replaced data

---

## New Page Builder Sections Created

I also created 6 brand new, fully editable section partials:

### 1. **Features Grid V1** (`features-grid-v1.blade.php`)
- Icon-based features showcase
- 3 style variations (icon-top, icon-left, minimal)
- 2, 3, or 4 column layouts
- FontAwesome or custom SVG icons
- Optional links per feature

### 2. **Newsletter CTA** (`newsletter-cta.blade.php`)
- Email subscription form
- Gradient/solid/image background styles
- Glassmorphism design
- Animated floating shapes
- Built-in feature checkmarks
- Privacy text

### 3. **Stats Counter** (`stats-counter.blade.php`)
- Animated number counters
- Counts up on scroll into view
- Optional icons per stat
- Gradient or solid backgrounds
- Suffix support (+, K, M, etc.)

### 4. **Pricing Table** (`pricing-table.blade.php`)
- Multi-column pricing plans
- Monthly/yearly billing toggle
- Featured plan highlighting
- Feature comparison checkmarks
- 2, 3, or 4 column layouts
- Hover effects

### 5. **Brand Logos** (`brand-logos.blade.php`)
- Partner/client logo showcase
- Grayscale/color/bordered styles
- 4, 5, or 6 column layouts
- Infinite scroll ticker animation for many logos
- Hover color transitions

### 6. **Timeline** (`timeline.blade.php`)
- History/journey/process display
- Vertical/horizontal/zigzag layouts
- Year badges with gradient
- Optional icons and images per milestone
- Animated connecting line
- Mobile-responsive

All sections:
- Follow your existing architecture
- Use Bootstrap grid + existing CSS
- Include placeholder states
- Are fully responsive
- Have multiple style variations
- Auto-appear in section library

---

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       └── Admin/
│           └── DepartmentTemplateController.php (NEW)

routes/
└── web.php (UPDATED - added department template routes)

resources/
└── views/
    └── admin/
        ├── department-template/
        │   └── edit.blade.php (NEW)
        ├── page-builder/
        │   ├── index.blade.php (UPDATED - fixed link)
        │   ├── features-grid-v1.blade.php (NEW)
        │   ├── newsletter-cta.blade.php (NEW)
        │   ├── stats-counter.blade.php (NEW)
        │   ├── pricing-table.blade.php (NEW)
        │   ├── brand-logos.blade.php (NEW)
        │   ├── timeline.blade.php (NEW)
        │   └── department-listing.blade.php (EXISTS - now works in custom pages)

storage/
└── app/
    └── content/
        └── department-templates/
            └── {api-slug}.json (CREATED ON SAVE)
```

---

## Testing

### Test the Fix:

1. **Go to**: http://127.0.0.1:8001/admin/page-builder

2. **Find the API Department Template card** (e.g., "GO CRM Live API")

3. **Click "Edit Template"**

4. **Should now navigate to**: `/admin/department-template/go-crm-live-api/edit`

5. **Editor should load** showing:
   - API name badge
   - Info banner about departments affected
   - Template variables guide
   - Empty sections list (or existing sections if saved before)
   - "Add Section" button

6. **Click "Add Section"** → Select a section type → Configure it → Save

7. **Click "Save Template"** → Should show success message

8. **Template is saved to**: `storage/app/content/department-templates/go-crm-live-api.json`

### Test Custom Pages:

1. **Go to**: http://127.0.0.1:8001/testerrrr

2. **Should display**:
   - Hero V1 section
   - Department listing section (8 departments)
   - Department listing section (4 departments)

3. **All sections should render properly** (no blank page)

---

## Usage Guide

### For Template Editing:

1. Navigate to **Admin → Page Builder**
2. Find the **API Department Templates** section at the top
3. Click **"Edit Template"** on the API you want to edit
4. **Add/Edit/Remove sections** using the visual builder
5. Use template variables like `{department_name}` in your content
6. Click **"Save Template"**
7. All departments from that API will now use this template

### For Custom Pages:

1. Navigate to **Admin → Page Builder**
2. Click **"Create New Page"** or edit existing page
3. Click **"Add Section"**
4. Choose from the section library (including the 6 new sections)
5. Configure section data
6. Save page
7. View at `http://127.0.0.1:8001/{slug}`

---

## Template Variables System

### How to Use:

When editing a department template, you can use these placeholders in ANY text field:

- **`{department_name}`** - Replaced with: "School of Business"
- **`{department_description}`** - Replaced with department's description from API
- **`{department_slug}`** - Replaced with: "school-of-business"

**Example:**

In template, you write:
```
"title": "Welcome to {department_name}"
"description": "Explore our {department_name} programs..."
```

On School of Business page, becomes:
```
"title": "Welcome to School of Business"
"description": "Explore our School of Business programs..."
```

On School of Engineering page, becomes:
```
"title": "Welcome to School of Engineering"
"description": "Explore our School of Engineering programs..."
```

---

## Benefits

✅ **Edit once, update all** - Change template → affects all departments from same API

✅ **Consistent branding** - All departments share the same design

✅ **Easy maintenance** - Don't need to edit each department individually

✅ **Dynamic content** - Template variables automatically fill with department data

✅ **Flexible sections** - Use any section from the library

✅ **Visual editing** - Drag-and-drop interface, no coding needed

✅ **Version control** - Templates stored as JSON files, easy to track changes

---

## Next Steps

### Recommended Enhancements:

1. **Template Preview** - Add preview button to see how template looks with sample department data

2. **Template Versioning** - Save template history, allow rollback to previous versions

3. **Template Duplication** - Clone template from one API to another

4. **Global Styles** - Define color scheme and typography once for all templates

5. **Conditional Sections** - Show/hide sections based on department properties (e.g., only show "Scholarships" section if department has scholarships)

6. **Template Library** - Pre-made templates users can import

7. **Multi-API Selection** - Apply same template to multiple APIs at once

---

## Troubleshooting

### Issue: Template not saving
**Solution:** Check file permissions on `storage/app/content/department-templates/` directory

### Issue: Template variables not replacing
**Solution:** Make sure DepartmentController is using the template system and calling the replace function

### Issue: Sections not showing
**Solution:** Check if sections are marked as `visible: true` in the JSON

### Issue: Can't find "Edit Template" button
**Solution:** Make sure the API has `department_count > 0` and is visible in the registry

---

## Summary

You now have a complete Department Template Management System:

✅ **Fixed** the redirect issue - Edit Template button now works

✅ **Created** DepartmentTemplateController for managing templates per API

✅ **Added** all necessary routes for CRUD operations

✅ **Built** visual template editor interface

✅ **Updated** Page Builder index to use correct routes

✅ **Created** 6 new editable section partials

✅ **Fixed** department-listing section to work in custom pages

The system is now ready to use! Navigate to `/admin/page-builder` and click "Edit Template" on any API with departments.
