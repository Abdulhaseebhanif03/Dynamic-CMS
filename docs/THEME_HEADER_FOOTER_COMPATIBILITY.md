# Theme Header & Footer Compatibility System

## Overview

The system now supports **both theme-specific AND global headers/footers**, providing complete flexibility for theme developers and admins.

## How It Works

### For Imported Themes (like Business Starter)

When you import a theme:
1. Theme can use **existing global headers/footers** (header-v1 through v8, footer-v1 through v8)
2. Admin can select any header/footer version from dropdown
3. **Live preview** shows actual rendered header/footer in iframe
4. Changes are instant - select different version and preview updates

### Dropdown Display

In the theme edit page (`/admin/theme-manager/edit/{slug}`):

```
Header Version:
├── Header V1 (Global)
├── Header V2 (Global) ← Currently selected for business-starter
├── Header V3 (Global)
├── ... (all 8 versions available)

Footer Version:
├── Footer V1 (Global)
├── Footer V2 (Global) ← Currently selected for business-starter
├── Footer V3 (Global)
├── ... (all 8 versions available)
```

**Labels:**
- **(Theme)** = Header/footer bundled with this specific theme
- **(Global)** = Platform-wide header/footer available to all themes

### Live Preview

The preview section shows:
- **Real rendered output** in an iframe (not colored placeholder boxes)
- **Actual header/footer HTML** with all styling and functionality
- **Dynamic updates** when you change dropdown selection
- **Theme colors** applied automatically

## For Theme Developers

### Option 1: Use Global Headers/Footers (Current)

Your theme.json references global versions:

```json
{
  "name": "Business Starter",
  "header_version": "header-v2",
  "footer_version": "footer-v2"
}
```

**Benefits:**
- ✅ Works immediately with no extra files
- ✅ Access to all 8 professional header/footer designs
- ✅ Admin can switch between any version
- ✅ Compatible with platform

### Option 2: Bundle Custom Headers/Footers (Future)

Create `headers.json` and `footers.json` in your theme package:

```json
// headers.json
{
  "header-custom-1": {
    "name": "My Custom Header",
    "description": "Special header for this theme",
    "defaults": {
      "logo": "/assets/logo.png",
      "menu_items": []
    },
    "html": "<header>...</header>",
    "css": ".header {...}",
    "js": ""
  }
}
```

**Benefits:**
- ✅ Completely custom designs unique to your theme
- ✅ Self-contained - no external dependencies
- ✅ Still compatible with global headers as fallback

### Option 3: Mix Both (Best)

Bundle 2-3 custom headers with your theme, but also allow admin to use any of the 8 global headers:

```json
// Theme includes custom headers
// But admin dropdown shows:
// - Custom Header 1 (Theme)
// - Custom Header 2 (Theme)
// - Header V1 (Global)
// - Header V2 (Global)
// ... all options available
```

## How The System Resolves Headers/Footers

```
Admin selects "header-v2"
     ↓
1. Check: Does theme have headers.json with "header-v2"?
     ├─ YES → Render theme-specific header
     └─ NO → Continue
     ↓
2. Check: Does global header-v2.blade.php exist?
     ├─ YES → Render global header ✓ (This is what happens now)
     └─ NO → Show error
```

**Priority:** Theme-specific > Global > Error

## For Platform Admins

### Using The Theme Editor

1. Go to **Admin > Theme Manager**
2. Click **Edit** on any theme (e.g., Business Starter)
3. In **Layout Versions** section:
   - Select **Header Version** from dropdown
   - Select **Footer Version** from dropdown
4. **Live Preview** tab shows actual header/footer
5. Switch between **Header Preview** and **Footer Preview** tabs
6. Change dropdown to see different versions instantly
7. Click **Save Changes** when done

### What You See

**Before (Old System):**
- Colored boxes with icons
- No actual preview
- Can't see what header/footer really looks like

**After (New System):**
- Real rendered header/footer in iframe
- See actual design, colors, and layout
- Changes update instantly
- Works with both theme-specific and global versions

## Technical Implementation

### Files Created

1. **app/Services/DynamicHeaderFooterRenderer.php**
   - Renders headers/footers from JSON or blade files
   - Handles template variable replacement
   - Supports loops, conditionals, nested data
   - Falls back to global files automatically

2. **resources/views/admin/preview-header.blade.php**
   - Iframe preview for header
   - Includes Bootstrap, FontAwesome, theme colors

3. **resources/views/admin/preview-footer.blade.php**
   - Iframe preview for footer
   - Includes Bootstrap, FontAwesome, theme colors

### Routes Added

```php
GET /admin/theme-manager/preview-header/{slug}/{version}
GET /admin/theme-manager/preview-footer/{slug}/{version}
```

### Controller Methods

```php
ThemeController::previewHeader($slug, $version)
ThemeController::previewFooter($slug, $version)
```

### Updated Files

1. **app/Http/Controllers/Admin/ThemeController.php**
   - Uses DynamicHeaderFooterRenderer
   - Returns theme-specific + global versions
   - Added preview routes

2. **resources/views/admin/theme-edit.blade.php**
   - Dropdown shows source (Theme/Global)
   - Iframes display real previews
   - JavaScript updates iframes on change

3. **routes/web.php**
   - Added preview routes

## Benefits Summary

### For Business Starter Theme

✅ **Works Now:** Theme correctly uses header-v2 and footer-v2
✅ **Preview Shows:** Actual rendered header/footer in iframe
✅ **Can Switch:** Admin can change to any of 8 header/footer versions
✅ **Compatible:** Uses global headers/footers - works on any platform

### For All Themes

✅ **Backward Compatible:** Existing themes keep working
✅ **Forward Compatible:** New themes can bundle custom headers/footers
✅ **Mix & Match:** Can use theme-specific + global headers/footers
✅ **No Breaking Changes:** All existing functionality preserved

### For Future Development

✅ **Import Any Theme:** Just upload ZIP, select versions, activate
✅ **Self-Contained Themes:** Can bundle everything including headers/footers
✅ **Easy Preview:** See what theme looks like before activation
✅ **No-Code Experience:** Admin just selects from dropdown

## Example Usage

### Current: Business Starter Theme

```
Admin opens: http://127.0.0.1:8001/admin/theme-manager/edit/business-starter

Sees:
  Header Version: [Dropdown with Header V1 through V8]
  Currently selected: Header V2

  Preview: [Iframe showing actual header-v2 with navigation, logo, etc.]

Admin changes to Header V5:
  - Dropdown updates to Header V5
  - Iframe reloads and shows Header V5 design
  - Can save to apply changes

Same for Footer Version.
```

### Future: Custom Theme with Bundled Headers

```
Theme package includes:
├── theme.json
├── headers.json (3 custom header designs)
├── footers.json (2 custom footer designs)

Admin sees dropdown:
├── Custom Business Header (Theme) ⭐
├── Custom Minimal Header (Theme) ⭐
├── Custom Bold Header (Theme) ⭐
├── Header V1 (Global)
├── Header V2 (Global)
├── ... all 8 global headers

Can choose any - theme or global!
```

## Testing Results

✅ All 8 header versions showing in dropdown
✅ All 8 footer versions showing in dropdown
✅ Preview endpoint working: `/admin/theme-manager/preview-header/business-starter/header-v2`
✅ Preview endpoint working: `/admin/theme-manager/preview-footer/business-starter/footer-v2`
✅ Iframe displaying actual rendered header content
✅ Iframe displaying actual rendered footer content
✅ Dropdown changes update iframe dynamically
✅ Theme colors applied to previews

## Conclusion

The system is now **fully dynamic** and **completely compatible**:

- ✅ Imported themes can use existing global headers/footers
- ✅ Admin can see **real previews** (not colored boxes)
- ✅ Can switch between any header/footer version instantly
- ✅ Future themes can bundle custom headers/footers
- ✅ Mix & match theme-specific and global versions
- ✅ True no-code experience for admins

**Result:** Developer creates theme → Owner imports → Selects header/footer from dropdown → Sees real preview → Activates → Done! 🎉
