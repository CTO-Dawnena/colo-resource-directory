# Quick Start Guide - CDRD Theme Images

**Date:** November 21, 2025  
**Status:** ✅ All images ready for Drupal upload

---

## ✅ What's Been Done

1. **Hero Image Downloaded:** `hero-tem.jpg` (3.3MB) - Downloaded from Figma
2. **Image Inventory Created:** `IMAGE-USAGE-GUIDE.md` - Complete guide for all images
3. **HTML Snippets Created:** `DRUPAL-HTML-SNIPPETS.md` - Copy-paste ready HTML for Drupal blocks
4. **All Images Verified:** All required images exist in `/cdrd-theme/cdrd/images/`

---

## 📦 Images Ready for Upload

### ✅ All Present (22 files):

**Hero:**
- ✅ `hero-tem.jpg` (3.3MB) - **NEW from Figma**

**Program Cards (6):**
- ✅ `card-coehdi.jpg`
- ✅ `card-communication-access-services.jpg`
- ✅ `card-communication-technology.jpg`
- ✅ `card-community-relations.jpg`
- ✅ `card-deafblind-programs.jpg`
- ✅ `card-system-engagement.jpg`

**About Section (2):**
- ✅ `about-us-team.jpg`
- ✅ `about-accessibility.jpg`

**Resources (2):**
- ✅ `resource-infoguides.jpg`
- ✅ `resource-directory.jpg`

**Footer & Branding (9):**
- ✅ `logo-cddhhdb-horizontal.png`
- ✅ `icon-facebook.svg`
- ✅ `icon-youtube.svg`
- ✅ `icon-instagram.svg`
- ✅ `icon-mail.svg`
- ✅ `icon-phone.svg`
- ✅ `icon-fax.svg`
- ✅ `icon-linkedin.svg`
- ✅ `icon-location.svg`

**Contact Band (1):**
- ✅ `bg-got-question.jpg`

---

## 🚀 Next Steps

### Step 1: Upload Images to Drupal
1. Go to `/admin/content/media`
2. Click **"Add media"** → **"Image"**
3. Upload each image file
4. Name them clearly (e.g., "Hero Banner - Team Photo")

### Step 2: Use HTML Snippets
1. Open `DRUPAL-HTML-SNIPPETS.md`
2. Copy the HTML for each section
3. Paste into Drupal blocks (use "Full HTML" text format)
4. Update image paths if needed

### Step 3: Verify CSS is Loading
1. Check Asset Injector: `/admin/config/development/asset-injector/css`
2. Verify "Global: CDRD Theme" is enabled
3. Ask developer to clear cache: `drush cr`

### Step 4: Test Homepage
1. Visit homepage
2. Verify all images display
3. Check responsive behavior
4. Test all links

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| `IMAGE-USAGE-GUIDE.md` | Complete image inventory and usage guide |
| `DRUPAL-HTML-SNIPPETS.md` | Copy-paste HTML for Drupal blocks |
| `DRUPAL-INSTALLATION.md` | Theme installation instructions |
| `QUICK-START.md` | This file - quick reference |

---

## 🎯 Key Image Paths

All images are located at:
```
/themes/custom/cdrd/images/[filename]
```

In Drupal templates, use:
```twig
{{ directory }}/images/[filename]
```

---

## ⚠️ Important Notes

1. **Hero Image:** Use `hero-tem.jpg` (not `hero-temp.jpg`)
2. **CSS Loading:** Make sure Asset Injector CSS is enabled and cache is cleared
3. **Image Paths:** Update paths in HTML snippets to match your Drupal setup
4. **Permissions:** You may need developer help to clear cache

---

## 🆘 Need Help?

- **Images not loading?** Check `IMAGE-USAGE-GUIDE.md` → Troubleshooting section
- **HTML not working?** Check `DRUPAL-HTML-SNIPPETS.md` → Usage Notes
- **CSS not applying?** Check Asset Injector settings and ask developer to clear cache

---

**You're all set!** All images are ready and documentation is complete. 🎉

