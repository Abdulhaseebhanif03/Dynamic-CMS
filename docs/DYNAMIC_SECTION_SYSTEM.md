# Dynamic Section System - Complete Documentation

## Overview

The Dynamic Section System allows administrators to create custom pages by dragging and dropping sections from any home version (home-v1 through home-v8) without writing any code. The system automatically loads default content from home JSON files and stores only edited/overridden fields in the custom page JSON.

## How It Works

### 1. Default Content Loading

When an admin adds a section (e.g., "hero-v2" or "about-v5") to a custom page:

1. **Default Data Source**: The system loads ALL default content from `storage/app/content/home-v2.json` (for hero-v2) or `storage/app/content/home-v5.json` (for about-v5)
2. **Complete Content**: This includes:
   - Text content (titles, subtitles, descriptions)
   - Images and SVG paths
   - Button labels and links
   - Spacing values
   - Animation settings
   - All nested data structures

### 2. Override System

The custom page JSON (`storage/app/content/custom-pages/{slug}.json`) stores ONLY:
- Sections added to the page
- Fields that admin has edited/customized
- Empty `data: []` for sections with no edits (uses 100% defaults)

**Example:**

```json
{
  "sections": [
    {
      "id": "abc123",
      "type": "hero-v2",
      "visible": true,
      "data": {
        "title": {
          "highlight": "Custom Text"  // Only this field is overridden
        }
      }
    }
  ]
}
```

In this example:
- The hero-v2 section loads from `home-v2.json`
- ALL default content is used (images, buttons, subtitle, etc.)
- ONLY the title.highlight field is replaced with "Custom Text"

### 3. Deep Merge Strategy

The `HomeSectionLoader` service performs a deep merge:

```php
$defaults = loadFromHomeJSON('home-v2.json', 'hero');
$overrides = $customPage['sections'][0]['data'];
$finalData = deepMerge($defaults, $overrides);
```

**Result**: Complete data structure with defaults + overrides

## Key Components

### 1. HomeSectionLoader Service
**File**: `app/Services/HomeSectionLoader.php`

**Purpose**: Loads section defaults from home JSON files and merges with page-specific overrides

**Key Method**:
```php
HomeSectionLoader::loadSectionData($sectionName, $version, $overrides)
```

- `$sectionName`: 'hero', 'about', 'courses', etc.
- `$version`: 'v1', 'v2', 'v3', etc.
- `$overrides`: Array of edited fields from page JSON
- **Returns**: Complete section data ready for rendering

**Features**:
- Handles nested "data" key in home JSONs
- Deep merges arrays recursively
- Provides fallback defaults if home JSON missing

### 2. Custom Page Rendering
**File**: `resources/views/pages/custom-page.blade.php`

**Flow**:
1. Detects section type (e.g., "hero-v2")
2. Extracts section name ("hero") and version ("v2")
3. Calls `HomeSectionLoader::loadSectionData()`
4. Includes the home section blade file with complete data
5. Renders with original home design and styling

### 3. Menu Builder Integration
**Files**:
- `app/Http/Controllers/Admin/PageManagerController.php`
- `resources/views/admin/page-manager.blade.php`

**Features**:
- Automatically lists all custom pages in menu builder
- Shows under "Custom Pages" section
- Displays draft badge for unpublished pages
- Allows drag-and-drop to header/footer menus

## Usage Guide

### For Administrators

#### Creating a Custom Page:

1. Go to **Admin > Page Builder**
2. Click **"Create New Page"**
3. Add sections by clicking on them in the library
4. Sections appear with full default content from home versions
5. Edit any field you want to customize
6. Save the page

#### Editing Content:

1. Click on a section to edit
2. Change text, images, or settings
3. Only edited fields are saved to page JSON
4. Unedited fields continue using home JSON defaults

#### Adding to Menu:

1. Go to **Admin > Page Manager > Menu Tab**
2. Find your page under **"Custom Pages"**
3. Check the page and click **"Add to Menu"**
4. Drag to reorder in header/footer
5. Save menu

### For Developers

#### Home JSON Structure:

```json
{
  "hero": {
    "data": {
      "title": {
        "before": "Find The",
        "highlight": "Best Platform",
        "after": "For Online Courses"
      },
      "subtitle": "Far far away, behind the word...",
      "button": {
        "text": "Admission Now",
        "url": "/signup"
      },
      "images_left": [
        {"src": "assets/img/hero_1.png", "class": "hero_img_1"}
      ],
      "spacing": {
        "top": 112,
        "bottom": 120
      }
    }
  }
}
```

#### Custom Page JSON Structure:

```json
{
  "id": "uuid",
  "title": "My Custom Page",
  "slug": "my-page",
  "status": "published",
  "sections": [
    {
      "id": "section-uuid",
      "type": "hero-v2",
      "visible": true,
      "data": {
        // Only overrides go here
        "button": {
          "text": "Custom Button Text"
        }
      },
      "styles": {
        "padding_top": "80",
        "background_color": "#f5f5f5"
      }
    }
  ]
}
```

## Benefits

### 1. Storage Efficiency
- Page JSONs are tiny (only store overrides)
- No duplication of default content
- Easy to update all pages by changing home JSON

### 2. Consistency
- All pages using hero-v2 share same defaults
- Updates to home JSON reflect everywhere
- Maintains design system integrity

### 3. Performance
- Single JSON read per section type per request
- Can be cached effectively
- Minimal data transfer

### 4. User Experience
- Admins see full content immediately
- No empty forms
- Clear what's default vs. customized
- Easy to revert to defaults

### 5. Maintainability
- One source of truth per section
- Easy to add new home versions
- No manual adapter updates needed
- Self-documenting structure

## Technical Details

### Deep Merge Algorithm

```php
protected static function deepMerge(array $defaults, array $overrides): array
{
    $result = $defaults;

    foreach ($overrides as $key => $value) {
        if (is_array($value) && isset($result[$key]) && is_array($result[$key])) {
            // Recursively merge arrays
            $result[$key] = self::deepMerge($result[$key], $value);
        } else {
            // Override the value
            $result[$key] = $value;
        }
    }

    return $result;
}
```

**Example**:
```php
$defaults = [
    'title' => ['before' => 'A', 'highlight' => 'B', 'after' => 'C'],
    'button' => ['text' => 'Click', 'url' => '/default']
];

$overrides = [
    'title' => ['highlight' => 'Custom'],
    'button' => ['text' => 'New Button']
];

$result = [
    'title' => ['before' => 'A', 'highlight' => 'Custom', 'after' => 'C'],
    'button' => ['text' => 'New Button', 'url' => '/default']
];
```

### Version Detection

The system automatically detects section types using regex:

```php
if (preg_match('/^(\w+)-(v\d+)$/', $sectionType, $matches)) {
    $sectionName = $matches[1];  // 'hero', 'about', etc.
    $version = $matches[2];       // 'v1', 'v2', etc.
}
```

### Blade File Resolution

1. Check for `partials.sections.home-v2.hero` (✓ Use this)
2. Fallback to `partials.page-builder.hero-v2`
3. Fallback to empty state

## Migration from Old System

The old `SectionDataAdapter` is **no longer needed** for the primary flow. The system now:

- Loads directly from home JSON files
- No manual field mapping required
- Automatically supports all home sections
- Works for home-v1 through home-v8

**Note**: The adapter can remain as a fallback for edge cases or legacy support.

## Future Enhancements

1. **Visual Override Indicators**: Show which fields are customized vs. defaults
2. **Bulk Revert**: Reset all overrides to defaults with one click
3. **Version Upgrades**: Migrate sections between versions (v1 → v2)
4. **Content Inheritance**: Clone sections with overrides to new pages
5. **JSON Validation**: Ensure override structure matches home JSON schema

## Testing

### Test Scenario 1: Fresh Section
1. Add hero-v2 section
2. Don't edit anything
3. Verify full content appears (images, text, buttons)
4. Check page JSON - should have `"data": {}`

### Test Scenario 2: Partial Override
1. Add about-v5 section
2. Change only the title
3. Verify other content uses defaults
4. Check page JSON - should only have title override

### Test Scenario 3: Menu Integration
1. Create custom page
2. Publish it
3. Open menu builder
4. Verify page appears under "Custom Pages"
5. Add to menu and save

## Troubleshooting

### Issue: Section shows empty/missing content
**Solution**: Check if home JSON file exists at `storage/app/content/home-v{X}.json`

### Issue: Overrides not applying
**Solution**: Clear view cache with `php artisan view:clear`

### Issue: Custom pages not in menu
**Solution**: Verify `PageManagerController::getCustomPages()` returns pages with `status: published`

### Issue: Wrong section version loading
**Solution**: Check section type format is `{name}-v{X}` (e.g., "hero-v2" not "hero_v2")

## Conclusion

The Dynamic Section System provides a powerful, efficient, and user-friendly way to build custom pages. By loading defaults from home JSON files and storing only overrides, it maintains consistency, reduces storage, and provides an excellent admin experience.

For questions or issues, refer to the code documentation in:
- `app/Services/HomeSectionLoader.php`
- `resources/views/pages/custom-page.blade.php`
- `app/Http/Controllers/Admin/PageBuilderController.php`
