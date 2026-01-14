# Quick Start Guide - Department Template System

## 🚀 What Was Built

A complete **Department Template Management System** that allows you to create a single template that automatically applies to all departments from an API source.

---

## 📍 Quick Access URLs

| Feature | URL | Purpose |
|---------|-----|---------|
| **Page Builder** | http://127.0.0.1:8001/admin/page-builder | Main admin dashboard |
| **Department Template** | http://127.0.0.1:8001/admin/department-template/go-crm-live/edit | Edit template for GO CRM API |
| **Test Custom Page** | http://127.0.0.1:8001/testerrrr | View custom page with departments |
| **About Page** | http://127.0.0.1:8001/about | View about page with department section |

---

## 🎯 How to Use

### 1. Edit Department Template

**Step 1:** Go to **Page Builder**
```
http://127.0.0.1:8001/admin/page-builder
```

**Step 2:** Find "API Department Templates" section at the top

**Step 3:** Click **"Edit Template"** on the API you want (e.g., GO CRM Live)

**Step 4:** You'll see:
- API badge showing which API
- Info about how many departments will be affected
- Template variables guide: `{department_name}`, `{department_description}`, `{department_slug}`
- Current template structure

---

### 2. Edit Department Section on About Page

**Step 1:** Go to **Page Builder**
```
http://127.0.0.1:8001/admin/page-builder
```

**Step 2:** Find "About" page and click **"Edit"**

**Step 3:** Scroll to the **Department section**

**Step 4:** Click **"Edit Section"** (pencil icon)

**Step 5:** Edit these fields:
- **Subtitle** - Small text above title (e.g., "DEPARTMENTS")
- **Title** - Main heading (e.g., "Popular Departments")
- **Description** - Text below title
- **Display Mode** - Choose:
  - **Auto** - Shows first N departments from API
  - **Manual** - Select specific departments to display
- **Department Count** - How many departments to show (e.g., 4, 8, 12)
- **Selected Departments** - (Only if Manual mode) Pick which departments

**Step 6:** Click **"Save Section"**

**Step 7:** Click **"Save Page"** at the top

**Step 8:** View changes at:
```
http://127.0.0.1:8001/about
```

---

### 3. Add Department Section to Any Page

**Step 1:** Edit or create a page in Page Builder

**Step 2:** Click **"Add Section"** button

**Step 3:** Find **"Department Listing"** in section library (under "Departments" category)

**Step 4:** Click to add it to your page

**Step 5:** Configure the section (same fields as above)

**Step 6:** Save page

**Step 7:** View on frontend

---

### 4. Use New Sections (Features, Newsletter, etc.)

**Available Sections:**
1. **Features Grid V1** - Icon-based features showcase
2. **Newsletter CTA** - Email subscription form
3. **Stats Counter** - Animated number counters
4. **Pricing Table** - Multi-column pricing plans
5. **Brand Logos** - Partner/client logo showcase
6. **Timeline** - History/journey/process display

**How to Use:**
1. Go to Page Builder → Edit any page
2. Click "Add Section"
3. Find the section you want
4. Configure it
5. Save page

---

## 🔧 File Locations

### Important Files

**Controllers:**
- `app/Http/Controllers/Admin/PageBuilderController.php` - Main page builder
- `app/Http/Controllers/Admin/DepartmentTemplateController.php` - Template management

**Views:**
- `resources/views/admin/department-template/edit.blade.php` - Template editor
- `resources/views/partials/about-section/department.blade.php` - Department section
- `resources/views/partials/page-builder/` - All reusable sections

**Data Storage:**
- `storage/app/content/department-templates/{api-slug}.json` - Templates per API
- `storage/app/content/custom-pages/{slug}.json` - Custom pages
- `storage/app/content/about/about.json` - About page configuration

**API Registry:**
- `storage/app/content/api-registry/api-registries.json` - API configurations

---

## 🎨 Template Variables

When editing a **Department Template**, you can use these placeholders anywhere in your content:

| Variable | Example Output |
|----------|----------------|
| `{department_name}` | "School of Business" |
| `{department_description}` | Department's description from API |
| `{department_slug}` | "school-of-business" |

**Example:**
```
Title: "Welcome to {department_name}"
↓
Becomes: "Welcome to School of Business"
```

---

## 📋 Common Tasks

### Change Number of Departments Displayed

1. Edit page in Page Builder
2. Find department section
3. Click "Edit Section"
4. Change "Department Count" field (e.g., from 4 to 8)
5. Save

### Choose Specific Departments to Display

1. Edit page in Page Builder
2. Find department section
3. Click "Edit Section"
4. Change "Display Mode" to **"Manual"**
5. Select departments from the list
6. Set "Department Count" to number selected
7. Save

### Add Department Section to Homepage

1. Go to Page Builder
2. Edit "Home" page
3. Click "Add Section"
4. Select "Department Listing"
5. Configure it
6. Save page

### Create Template for All Departments

1. Go to Page Builder
2. Click "Edit Template" on your API (under "API Department Templates")
3. View template information
4. Sections will apply to all departments from that API

---

## 🐛 Troubleshooting

### Department Section Not Showing

**Check:**
- Is DepartmentSyncService returning data? (Check API connection)
- Is department_count > 0?
- Are departments marked as visible in API data?
- Check browser console for errors

### Edit Template Button Redirecting

**Solution:** Should be fixed now, button links to:
```
/admin/department-template/{api-slug}/edit
```

Not to:
```
/admin/page-builder/department/edit
```

### Header Dropdowns Not Working

**Solution:** Already fixed:
- Removed overflow:hidden from header
- Animations only on hover
- All 8 header files updated

### Custom Page Not Displaying

**Check:**
- File exists at: `storage/app/content/custom-pages/{slug}.json`
- Section partials exist in: `resources/views/partials/page-builder/`
- Route is registered (should auto-register)

---

## ⚡ Performance Tips

1. **Department Data is Cached** - API fetches are cached for speed
2. **Clear Caches** - If changes don't appear:
   ```bash
   php artisan cache:clear
   php artisan view:clear
   ```

3. **Optimize for Production:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 📚 Full Documentation

For complete details, see:
- `docs/DEPARTMENT-TEMPLATE-SYSTEM.md` - Complete system guide
- `docs/IMPLEMENTATION-STATUS.md` - Implementation status and testing

---

## ✅ Quick Test

**Test Everything Works:**

1. **Department Section:**
   - Visit: http://127.0.0.1:8001/about
   - Should show departments with icons

2. **Edit Department Section:**
   - Go to: http://127.0.0.1:8001/admin/page-builder
   - Edit "About" page
   - Find department section → Edit → Change department count → Save
   - Refresh about page → Verify changes

3. **Custom Page:**
   - Visit: http://127.0.0.1:8001/testerrrr
   - Should show 3 sections including 2 department listings

4. **Department Template:**
   - Go to: http://127.0.0.1:8001/admin/page-builder
   - Click "Edit Template" on GO CRM Live API
   - Should load template editor page (not redirect)

5. **Header Navigation:**
   - Visit homepage
   - Hover over menu items
   - Dropdowns should open correctly

---

## 🎉 You're Ready!

All systems are operational and ready to use. If you have questions, refer to the full documentation in the `docs/` folder.

**Key Files:**
- `docs/QUICK-START-GUIDE.md` (this file)
- `docs/DEPARTMENT-TEMPLATE-SYSTEM.md`
- `docs/IMPLEMENTATION-STATUS.md`

Happy building! 🚀
