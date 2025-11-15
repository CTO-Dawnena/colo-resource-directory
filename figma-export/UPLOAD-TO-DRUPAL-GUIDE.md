# Upload CSS and Images to Drupal - Step by Step

## Prerequisites

- Access to Drupal admin panel (`/admin`)
- Admin or content editor permissions
- Asset Injector module installed (for CSS)

## Part 1: Upload CSS File

### Step 1: Access Asset Injector

1. Go to: `/admin/config/development/asset-injector/css`
2. Or navigate: **Configuration** → **Development** → **Asset Injector** → **CSS**

### Step 2: Create New CSS Asset

1. Click **"Add CSS asset"** button
2. Fill in the form:

   **Basic Settings:**
   - **Label**: `Figma Design - CDDHHDB`
   - **Machine name**: `figma_design_cddhhdb`
   - **CSS**: Copy entire contents of `figma-export/css/figma-combined.css`

   **Scope Settings:**
   - **Pages**: Choose one:
     - **All pages** (recommended for global styles)
     - **Specific pages** (if you want to limit where it loads)
   
   **Advanced Settings:**
   - **Preprocess**: ✅ Yes (recommended)
   - **Cache**: ✅ Yes
   - **Weight**: `100` (to load after theme CSS)

3. Click **"Save"**

### Step 3: Clear Cache

1. Go to: `/admin/config/development/performance`
2. Click **"Clear all caches"**
3. Or use Drush: `drush cr`

### Step 4: Verify CSS is Loading

1. Visit your site
2. Right-click → **Inspect Element**
3. Check **Network** tab → Look for CSS file
4. Or check **Elements** tab → Look for CSS variables in `<style>` tag

---

## Part 2: Upload Images to Media Library

### Step 1: Access Media Library

1. Go to: `/admin/content/media`
2. Or navigate: **Content** → **Media**

### Step 2: Add Media Items

For each image:

1. Click **"Add media"** button
2. Select **"Image"** media type
3. Fill in the form:

   **Image:**
   - Click **"Choose File"** or drag & drop
   - Select image from `figma-export/images/`

   **Name:**
   - Enter descriptive name (e.g., "CDDHHDB Logo Horizontal")

   **Alternative Text:**
   - Enter alt text for accessibility
   - Example: "Colorado Commission for the Deaf, Hard of Hearing, and DeafBlind logo"

   **Tags** (optional):
   - Add tags like: `logo`, `hero`, `icon`, `card`

4. Click **"Save"**

### Step 3: Organize Media

Create folders or use tags to organize:
- **Logos**: Tag with `logo`
- **Hero Images**: Tag with `hero`
- **Icons**: Tag with `icon`
- **Card Images**: Tag with `card`

### Step 4: Update Content to Use Images

After uploading images:

1. **Edit pages** that need images
2. **Add media** → Select uploaded image
3. **Apply CSS classes** if needed:
   - `.hero-image` for hero images
   - `.card-image` for card images
   - `.logo` for logos

---

## Part 3: Update Drupal Views/Blocks

### Step 1: Identify Views/Blocks to Update

Common areas to update:
- **Homepage**: Hero section, program cards
- **Program Pages**: Hero images, sidebar navigation
- **Header**: Logo, navigation
- **Footer**: Logo, contact info

### Step 2: Update Views

1. Go to: `/admin/structure/views`
2. **Edit** relevant views
3. **Add fields** or **modify existing fields**
4. **Apply CSS classes**:
   - Use classes from `figma-combined.css`
   - Example: `.button-primary`, `.card`, `.sidebar-nav-item`

### Step 3: Update Blocks

1. Go to: `/admin/structure/block`
2. **Configure** blocks
3. **Add CSS classes** in block settings
4. **Update content** to match Figma design

### Step 4: Update Content Types

If using content types:

1. Go to: `/admin/structure/types`
2. **Manage fields** for each content type
3. **Add CSS classes** to fields
4. **Update display settings**

---

## Part 4: Test Implementation

### Checklist

- [ ] CSS file uploaded and loading
- [ ] All images uploaded to Media Library
- [ ] Images displaying correctly
- [ ] Typography matches Figma (Crete Round, Inter fonts)
- [ ] Colors match Figma (#252b69, #fed107)
- [ ] Buttons styled correctly
- [ ] Header/Footer styled correctly
- [ ] Cards styled correctly
- [ ] Sidebar navigation styled correctly
- [ ] Responsive design working

### Common Issues

**CSS not loading:**
- Clear cache
- Check Asset Injector settings
- Verify CSS syntax is correct

**Images not displaying:**
- Check file permissions
- Verify image paths
- Check Media Library settings

**Styles not applying:**
- Check CSS class names match HTML
- Verify CSS specificity
- Check for conflicting styles

---

## Quick Reference: CSS Classes

Use these classes from `figma-combined.css`:

- **Buttons**: `.button-primary`, `.yellow-button`
- **Cards**: `.card`, `.program-card`
- **Navigation**: `.sidebar-nav`, `.sidebar-nav-item`
- **Layout**: `.container`, `.section`
- **Typography**: Already applied via `h1`, `h2`, `p`, etc.

---

## Need Help?

If you encounter issues:
1. Check Drupal logs: `/admin/reports/dblog`
2. Verify Asset Injector is enabled
3. Check browser console for errors
4. Verify CSS file syntax


