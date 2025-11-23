# CDRD Theme - Image Usage Guide for Drupal

**Last Updated:** November 21, 2025  
**Location:** `/cdrd-theme/cdrd/images/`

This guide shows exactly where each image should be used in your Drupal homepage and how to reference them.

---

## 📋 Image Inventory Checklist

### ✅ HERO SECTION (Top of Homepage)

| Image File | Status | Usage Location | Drupal Path |
|------------|--------|---------------|-------------|
| `hero-tem.jpg` | ✅ Ready | Hero banner background | Homepage hero section |
| `hero-team-pic.jpg` | ✅ Backup | Alternative hero image | Optional replacement |

**How to Use:**
- Upload `hero-tem.jpg` to Drupal Media Library
- Use in homepage hero block/region
- CSS applies dark overlay: `rgba(27, 31, 76, 0.5)` + `rgba(0, 0, 0, 0.25)`
- Dimensions: 1440px × 726px (from Figma)

---

### ✅ PROGRAM CARDS (Our Programs Section)

| Image File | Status | Program Name | Drupal Usage |
|------------|--------|--------------|--------------|
| `card-coehdi.jpg` | ✅ Ready | Colorado Early Hearing Detection & Intervention | Program card image |
| `card-communication-access-services.jpg` | ✅ Ready | Communication Access Services | Program card image |
| `card-communication-technology.jpg` | ✅ Ready | Communication Technology & Access Program | Program card image |
| `card-community-relations.jpg` | ✅ Ready | Community Relations | Program card image |
| `card-deafblind-programs.jpg` | ✅ Ready | DeafBlind Programs | Program card image |
| `card-system-engagement.jpg` | ✅ Ready | System Engagement | Program card image |

**How to Use:**
- Upload all 6 images to Drupal Media Library
- Assign each to its corresponding Program content type
- Images display in `.program-card__image` container
- CSS: `aspect-ratio: 4 / 3`, `object-fit: cover`
- Dimensions: 413px × 300px (from Figma)

**Drupal Template Reference:**
```twig
<article class="program-card">
  <div class="program-card__image">
    <img src="{{ directory }}/images/card-communication-access-services.jpg" alt="...">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">Program Name</h3>
  </div>
</article>
```

---

### ✅ ABOUT SECTION (About Us Grid)

| Image File | Status | Usage | Drupal Location |
|------------|--------|-------|----------------|
| `about-us-team.jpg` | ✅ Ready | "Who we are" card | About Us section, left card |
| `about-accessibility.jpg` | ✅ Ready | "Our commitment to accessibility" card | About Us section, right card |

**How to Use:**
- Upload both images to Drupal Media Library
- Use in About Us section cards
- CSS: `.about-card__image` with `aspect-ratio: 4 / 3`
- Dimensions: 632px × 450px (from Figma)

**Drupal Template Reference:**
```twig
<article class="about-card">
  <div class="about-card__image">
    <img src="{{ directory }}/images/about-us-team.jpg" alt="...">
  </div>
  <div class="about-card__body">
    <h3 class="about-card__title">Who we are</h3>
  </div>
</article>
```

---

### ✅ RESOURCES SECTION (Dark Blue Background)

| Image File | Status | Resource Type | Drupal Usage |
|------------|--------|---------------|--------------|
| `resource-infoguides.jpg` | ✅ Ready | InfoGuides card background | Resources section, left card |
| `resource-directory.jpg` | ✅ Ready | Resource Directory card background | Resources section, right card |

**How to Use:**
- Upload both images to Drupal Media Library
- Use as background images in resource cards
- CSS applies dark overlay: `rgba(27, 31, 76, 0.85)`
- Dimensions: 612px × 380px (from Figma)

**Drupal Template Reference:**
```twig
<article class="resource-card">
  <div class="resource-card__image">
    <img src="{{ directory }}/images/resource-infoguides.jpg" alt="...">
  </div>
  <div class="resource-card__body">
    <h3 class="resource-card__title">InfoGuides</h3>
  </div>
</article>
```

---

### ✅ FOOTER & BRANDING

| Image File | Status | Usage Location | Notes |
|------------|--------|---------------|-------|
| `logo-cddhhdb-horizontal.png` | ✅ Ready | Footer logo | Main footer branding |
| `icon-facebook.svg` | ✅ Ready | Footer social links | Social media icon |
| `icon-youtube.svg` | ✅ Ready | Footer social links | Social media icon |
| `icon-instagram.svg` | ✅ Ready | Footer social links | Social media icon |
| `icon-mail.svg` | ✅ Ready | Footer contact info | Contact icon |
| `icon-phone.svg` | ✅ Ready | Footer contact info | Contact icon |
| `icon-fax.svg` | ✅ Ready | Footer contact info | Contact icon (optional) |
| `icon-linkedin.svg` | ✅ Ready | Footer social links | Social media icon (optional) |
| `icon-location.svg` | ✅ Ready | Footer contact info | Address/location icon |

**How to Use:**
- Upload logo PNG to Media Library
- SVG icons can be used directly or uploaded
- Footer CSS: `.cdrd-footer-logo`, `.cdrd-footer-socials`, `.cdrd-footer-contact-item`
- Logo dimensions: 480px × 76px (from CSS)

**Drupal Template Reference:**
```twig
<div class="cdrd-footer-logo">
  <img src="{{ directory }}/images/logo-cddhhdb-horizontal.png" alt="CDDHHDB Logo">
</div>
<div class="cdrd-footer-socials">
  <a href="#"><img src="{{ directory }}/images/icon-facebook.svg" alt="Facebook"></a>
  <a href="#"><img src="{{ directory }}/images/icon-youtube.svg" alt="YouTube"></a>
</div>
```

---

### ✅ CONTACT BAND ("Got Question?" Section)

| Image File | Status | Usage | CSS Class |
|------------|--------|-------|-----------|
| `bg-got-question.jpg` | ✅ Ready | Contact band background | `.homepage-section--contact` |

**How to Use:**
- Upload to Drupal Media Library
- Use as background image for contact/pre-footer section
- CSS: `background-image: url('../images/bg-got-question.jpg')`
- CSS overlay: `rgba(27, 31, 76, 1)` (dark blue)
- Dimensions: 1440px × 213px (from Figma)

**Drupal Template Reference:**
```twig
<section class="homepage-section homepage-section--contact">
  <div class="contact-band">
    <h2 class="contact-band__title">Need help or have a question?</h2>
  </div>
</section>
```

---

## 🎨 CSS Image References

### Hero Section
The hero image is referenced in CSS via background-image property. Check `cdrd-combined.css`:
- Line ~437: `.homepage-section--contact` uses `bg-got-question.jpg`

### Image Paths in Templates
All images use Drupal's `{{ directory }}` variable:
```twig
<img src="{{ directory }}/images/hero-tem.jpg" alt="...">
```

---

## 📤 Upload Steps for Drupal

### Step 1: Upload Images to Media Library
1. Go to `/admin/content/media`
2. Click **"Add media"** → **"Image"**
3. Upload each image file
4. Name them clearly (e.g., "Hero Banner - Team Photo")

### Step 2: Assign Images to Content
- **Hero Image:** Assign to homepage block/region
- **Program Cards:** Assign to each Program content type's image field
- **About Cards:** Assign to About Us section blocks
- **Resource Cards:** Assign to Resources section blocks
- **Footer Logo:** Assign to Footer block
- **Icons:** Can be used directly in templates or uploaded

### Step 3: Verify Image Paths
- Check that images load: `/themes/custom/cdrd/images/[filename]`
- Verify CSS background-image paths are correct
- Test responsive behavior

---

## 🔍 Missing Images (Optional)

These were mentioned but may not be needed based on Figma design:

- `card-education.jpg` - Not found (you have `card-communication-technology.jpg` instead)
- `icon-hands-asl-interpreting.svg` - Not used in homepage (program cards use photos)
- `icon-list-dropdown.svg` - Not used in homepage
- `icon-books.svg` - Not used in homepage
- `icon-people-group.svg` - Not used in homepage

**Note:** The Figma design uses **photo-based program cards**, not icon-based cards. The icons above are optional and may be used elsewhere in the site.

---

## ✅ Final Checklist

Before going live, verify:

- [ ] All images uploaded to Drupal Media Library
- [ ] Hero image (`hero-tem.jpg`) displays correctly
- [ ] All 6 program card images display
- [ ] About section images display
- [ ] Resource section images display with overlay
- [ ] Footer logo displays
- [ ] Footer icons display
- [ ] Contact band background displays
- [ ] All images are optimized (compressed if needed)
- [ ] Alt text added to all images for accessibility
- [ ] Images work on mobile/responsive views

---

## 🆘 Troubleshooting

**Images not displaying:**
- Check file permissions: `chmod 644 images/*`
- Verify paths: `/themes/custom/cdrd/images/[filename]`
- Clear Drupal cache: Ask developer to run `drush cr`
- Check browser console for 404 errors

**CSS background images not showing:**
- Verify CSS path: `url('../images/bg-got-question.jpg')`
- Check that CSS is loading (Asset Injector)
- Verify file exists in correct location

**Images look pixelated:**
- Ensure images are exported at correct size from Figma
- Check image dimensions match CSS requirements
- Verify `object-fit: cover` is applied

---

## 📝 Notes

- All images are stored in: `/cdrd-theme/cdrd/images/`
- Hero image was downloaded from Figma on Nov 21, 2025
- Image naming follows Drupal conventions (lowercase, hyphens)
- SVG icons can be used inline or as separate files
- JPG images are optimized for web use

---

**Need Help?** Contact your developer or refer to:
- `DRUPAL-INSTALLATION.md` for theme setup
- `ASSET-INJECTOR-SETUP.md` for CSS injection
- Drupal Media Library documentation

