# Department System - Quick Start Guide

**Status:** ✅ Ready to Use
**Date:** January 10, 2026

---

## 🚀 Quick Setup (5 Minutes)

### Step 1: Register Your API

1. **Login to Admin Panel:**
   ```
   http://127.0.0.1:8001/admin
   ```

2. **Navigate to API Registry:**
   - Click sidebar → **Dynamic Content** → **API Registry**
   - Or direct URL: `http://127.0.0.1:8001/admin/api-registry`

3. **Click "Register New API"**

4. **Fill the Form:**
   ```
   API Name:              Lead API v4
   Description:           Get brand schools/departments
   API Type:              REST API
   Base URL:              https://leadapiv4.gocrmlive.com
   Department Endpoint:   /metadata/GetBrandSchools
   Authentication Type:   No Authentication
   Timeout:               30 seconds
   Retry Attempts:        3
   Active:                ✓ Checked
   ```

5. **Click "Register API"**

### Step 2: Test & Sync

1. **Test Connection:**
   - On API Registry page, find your API
   - Click **"Test Connection"** button
   - Should show: "✓ Connection Successful!"

2. **Sync Departments:**
   - Click **"Sync Now"** button
   - Wait for success message
   - Should show: "Synced 16 departments successfully!"

### Step 3: Manage Departments

1. **Navigate to Departments:**
   - Sidebar → **Dynamic Content** → **Departments**
   - Or: `http://127.0.0.1:8001/admin/departments`

2. **Configure Visibility:**
   - Toggle switches to show/hide departments
   - Green = Visible, Gray = Hidden

3. **Reorder (Optional):**
   - Drag departments by the ⋮⋮ handle
   - Order saves automatically

### Step 4: View Frontend

1. **Department List Page:**
   ```
   http://127.0.0.1:8001/departments
   ```
   - Shows grid of all visible departments
   - Beautiful cards with hover effects

2. **Department Detail Page:**
   ```
   Click any department card
   Or direct: http://127.0.0.1:8001/Business-Management
   ```
   - Shows full department information
   - 6 sections: Hero, About, Featured, Stats, Rankings, Unlock

---

## 📝 Expected API Response Format

Your API should return data in this format:

```json
{
  "Status": true,
  "Message": "Success",
  "Data": [
    {
      "SchoolId": 1,
      "SchoolName": "Business and Management",
      "EndPoint": "Business-Management",
      "H1": "College of Business Management",
      "H1Description": "Empowering future business leaders...",
      "H2": "About the College",
      "H2Description": "At the College of Business...",
      "H3": "Featured Programs",
      "H3Description": "Explore our top programs...",
      "H4": "Statistics & Achievements",
      "H4Description": "Our success in numbers...",
      "H5": "Rankings & Recognition",
      "H5Description": "Nationally recognized programs...",
      "H6": "Start Your Journey",
      "H6Description": "Ready to begin? Apply today..."
    }
  ]
}
```

**Alternative formats supported:**
- `"data"` instead of `"Data"` (lowercase)
- Direct array without wrapper: `[{...}, {...}]`
- Case-insensitive field names

---

## 🎨 Customize Variables

1. **Navigate to Variables:**
   - Sidebar → **Dynamic Content** → **Variables**
   - Or: `http://127.0.0.1:8001/admin/departments/variables`

2. **Edit Existing Variables:**
   - `[Var_BrandName]` → Change to your brand name
   - `[Var_BrandShortName]` → Short version
   - Click **"Save All Changes"**

3. **Add New Variable:**
   - Format: `[Var_YourVariableName]`
   - Example: `[Var_UniversityCity]` → "New York"
   - Click **"Add Variable"**

4. **Use in API:**
   ```json
   {
     "H1": "Welcome to [Var_BrandName]",
     "H1Description": "Study at [Var_BrandName] in [Var_UniversityCity]"
   }
   ```
   Automatically becomes:
   ```
   "Welcome to EduCVE"
   "Study at EduCVE in New York"
   ```

---

## 🎨 Change Theme (Auto-Syncs!)

1. **Navigate to Theme Manager:**
   - Sidebar → **Appearance** → **Theme Manager**

2. **Activate Different Theme:**
   - Browse available themes
   - Click **"Activate"** on any theme

3. **Change Colors:**
   - Click **"Edit"** on active theme
   - Update primary/secondary colors
   - Click **"Save Changes"**

4. **Change Header/Footer:**
   - Select different Header Version (v1-v8)
   - Select different Footer Version (v1-v8)
   - Click **"Save"**

5. **See Magic!** ✨
   - Visit `/departments` or any department page
   - Colors, fonts, header, footer all updated automatically!

---

## 🔍 Troubleshooting

### Issue: "No Departments Available" on list page

**Solution:**
```bash
1. Check if API is synced:
   Admin → API Registry → Check sync status

2. Check department visibility:
   Admin → Departments → Toggle visibility ON

3. Clear cache:
   cd your-project
   php artisan cache:clear
   php artisan route:clear
```

### Issue: Department detail page shows 404

**Solution:**
```bash
1. Clear routes:
   php artisan route:clear

2. Verify department exists:
   Admin → Departments → Check if department is listed

3. Check endpoint spelling:
   Must match exactly (case-sensitive)
   Example: "Business-Management" not "business-management"
```

### Issue: Assets not loading (jQuery errors)

**Solution:**
Already fixed! Files now use correct versions:
- ✅ jquery-3.7.1.min.js (was 3.6.0)
- ✅ jquery.slick.min.js (correct name)

If still issues:
```bash
1. Check if files exist:
   ls public/assets/js/jquery-3.7.1.min.js

2. Clear browser cache:
   Ctrl + Shift + R (hard refresh)

3. Check permissions:
   chmod -R 755 public/assets
```

### Issue: Theme not applying to departments

**Solution:**
```bash
1. Verify theme is active:
   Admin → Theme Manager → Check green "Active" badge

2. Clear cache:
   php artisan cache:clear
   php artisan view:clear

3. Hard refresh browser:
   Ctrl + Shift + R
```

---

## 📱 All URLs Reference

### Admin URLs:
```
Dashboard:           http://127.0.0.1:8001/admin
API Registry:        http://127.0.0.1:8001/admin/api-registry
  ├─ Create:         /admin/api-registry/create
  └─ Edit:           /admin/api-registry/{slug}/edit

Departments:         http://127.0.0.1:8001/admin/departments
Variables:           http://127.0.0.1:8001/admin/departments/variables
Theme Manager:       http://127.0.0.1:8001/admin/theme-manager
```

### Frontend URLs:
```
Home:                http://127.0.0.1:8001/
Department List:     http://127.0.0.1:8001/departments

Department Details:
  Business:          http://127.0.0.1:8001/Business-Management
  Education:         http://127.0.0.1:8001/Education
  Computer:          http://127.0.0.1:8001/Computer-Science
  ... (dynamic based on API)
```

---

## ✅ Feature Checklist

After setup, verify these features work:

### Admin Panel:
- [ ] Sidebar shows "Dynamic Content" section
- [ ] Can access API Registry
- [ ] Can access Departments
- [ ] Can access Variables
- [ ] All pages load without errors

### API Management:
- [ ] Can register new API
- [ ] "Test Connection" works
- [ ] "Sync Now" fetches departments
- [ ] Sync success message shows count
- [ ] API logs record requests

### Department Management:
- [ ] Department list shows synced data
- [ ] Can toggle visibility (show/hide)
- [ ] Can drag to reorder
- [ ] Stats show correct counts
- [ ] Changes save successfully

### Variables:
- [ ] Can view existing variables
- [ ] Can edit variable values
- [ ] Can add new variables
- [ ] Variables apply to departments
- [ ] `[Var_BrandName]` replaced correctly

### Frontend - List Page:
- [ ] `/departments` loads successfully
- [ ] Shows grid of department cards
- [ ] Cards display correct info
- [ ] Hover effects work
- [ ] Cards are clickable
- [ ] API badge shows source

### Frontend - Detail Pages:
- [ ] Individual department URLs work
- [ ] All 6 sections display
- [ ] Hero section shows H1 data
- [ ] About section shows H2 data
- [ ] Other sections show H3-H6 data
- [ ] Variables replaced in content

### Theme Integration:
- [ ] Department pages use active theme
- [ ] Header version applies correctly
- [ ] Footer version applies correctly
- [ ] Theme colors apply
- [ ] Theme fonts apply
- [ ] Changing theme updates departments

---

## 🎯 Success Indicators

**System is working correctly when you see:**

✅ Admin sidebar has "Dynamic Content" section
✅ API Registry shows your registered API
✅ Departments page shows list of synced departments
✅ `/departments` shows beautiful grid
✅ Clicking card opens detail page
✅ Detail page shows all 6 sections
✅ Navigation menu has "Departments" dropdown
✅ Page Manager shows departments
✅ Theme colors apply to department pages
✅ Variables replace correctly in content

---

## 🚨 Common Mistakes to Avoid

1. **❌ Wrong API endpoint format**
   ```
   Wrong: metadata/GetBrandSchools
   Right: /metadata/GetBrandSchools (with leading slash)
   ```

2. **❌ Forgetting to sync after API registration**
   ```
   After registering API, must click "Sync Now"
   Departments won't appear until synced
   ```

3. **❌ Not clearing cache after changes**
   ```bash
   Always run after changes:
   php artisan cache:clear
   php artisan route:clear
   ```

4. **❌ Using wrong variable format**
   ```
   Wrong: {Var_BrandName} or $Var_BrandName
   Right: [Var_BrandName]
   ```

5. **❌ Case-sensitive endpoints**
   ```
   API returns: "Business-Management"
   Must use exactly: /Business-Management
   Not: /business-management or /BUSINESS-MANAGEMENT
   ```

---

## 📊 Performance Tips

1. **Cache Duration:**
   - Departments cached for 1 hour
   - Variables cached for 1 hour
   - Menu items cached for 1 hour

2. **Manual Cache Clear:**
   ```bash
   # Clear all caches
   php artisan cache:clear

   # Clear specific cache
   Cache::forget('departments_all');
   Cache::forget('department_variables');
   ```

3. **Optimize Assets:**
   - CSS/JS already minified
   - Images auto-optimized
   - Lazy loading enabled

---

## 🎓 Best Practices

1. **API Response:**
   - Keep descriptions concise (2-3 sentences)
   - Use proper HTML in descriptions if needed
   - Include all H1-H6 fields even if empty

2. **Department Names:**
   - Use clear, descriptive names
   - Keep under 50 characters
   - Avoid special characters

3. **Endpoints:**
   - Use kebab-case: `Business-Management`
   - Keep short and memorable
   - No spaces or special chars

4. **Variables:**
   - Create once, reuse everywhere
   - Use descriptive names
   - Update centrally, applies globally

---

## 💡 Pro Tips

1. **Bulk Operations:**
   ```
   Show all departments at once:
   Admin → Departments → "Show All" button

   Hide all:
   Click "Hide All" button
   ```

2. **API Testing:**
   ```
   Before syncing, always test connection
   Verifies credentials and endpoint
   Shows response time
   ```

3. **Theme Switching:**
   ```
   Preview themes before activating
   Changes apply to all pages including departments
   No code changes needed
   ```

4. **Navigation:**
   ```
   Departments auto-appear in nav menu
   Under "Departments" dropdown
   Order matches admin ordering
   ```

---

## 📞 Quick Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:clear

# Check routes
php artisan route:list | grep department

# Start server
php artisan serve

# Check logs
tail -f storage/logs/laravel.log
```

---

## 🎉 You're All Set!

Your dynamic department system is now **fully operational**!

**Next Steps:**
1. Register your API ✓
2. Sync departments ✓
3. Manage visibility ✓
4. Customize variables ✓
5. Visit frontend pages ✓

**Need Help?**
- Check documentation in `docs/` folder
- Review API logs in admin panel
- Check Laravel logs for errors

---

**Happy Managing! 🚀**

*System Version: 1.0.0*
*Last Updated: January 10, 2026*
