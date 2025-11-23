# Images by Section - Complete Guide for Tyler

**Date:** November 21, 2025  
**Purpose:** All images organized by homepage section for upload to Drupal

---

## 📦 Complete Image Package

**Main Zip File:** `homepage-images.zip` (49MB)  
**Location:** `/cdrd-theme/cdrd/homepage-images.zip`  
**Contains:** All 22 images listed below

---

## 🎯 SECTION 1: HERO SECTION

**Purpose:** Large banner image at top of homepage  
**CSS Class:** `.cdrd-hero`

| Image File | Size | Usage | CSS Reference |
|------------|------|-------|---------------|
| `hero-tem.jpg` | 3.3MB | Hero background image | `background-image: url('/themes/custom/cdrd/images/hero-tem.jpg')` |
| `hero-team-pic.jpg` | 3.3MB | Backup/alternative hero | Optional |

**CSS Needed in Asset Injector:**
```css
.cdrd-hero {
  background-image: url('/themes/custom/cdrd/images/hero-tem.jpg');
  background-size: cover;
  background-position: center;
  position: relative;
  padding: 3rem 0 2rem;
}
.cdrd-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(27, 31, 76, 0.5) 0%, rgba(27, 31, 76, 0.5) 100%), linear-gradient(90deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.25) 100%);
}
.cdrd-hero__content {
  position: relative;
  z-index: 1;
  color: white;
}
```

---

## 📋 SECTION 2: "FIND WHAT YOU NEED" CARDS

**Purpose:** Quick action cards (Find Services, Our Programs, InfoResources, About Us)  
**CSS Class:** Uses Font Awesome icons (no images needed)

**Note:** These use Font Awesome icons (`fa-hands-asl-interpreting`, `fa-list-dropdown`, etc.) - no image files required.

---

## 🎓 SECTION 3: OUR PROGRAMS SECTION

**Purpose:** Program cards grid (6 cards)  
**CSS Class:** `.program-card`, `.program-card__image`

| Image File | Size | Program Name | HTML Usage |
|------------|------|--------------|------------|
| `card-coehdi.jpg` | ~300KB | Colorado Early Hearing Detection & Intervention | `<img src="/themes/custom/cdrd/images/card-coehdi.jpg">` |
| `card-communication-access-services.jpg` | ~300KB | Communication Access Services | `<img src="/themes/custom/cdrd/images/card-communication-access-services.jpg">` |
| `card-communication-technology.jpg` | ~300KB | Communication Technology & Access Program | `<img src="/themes/custom/cdrd/images/card-communication-technology.jpg">` |
| `card-community-relations.jpg` | ~300KB | Community Relations | `<img src="/themes/custom/cdrd/images/card-community-relations.jpg">` |
| `card-deafblind-programs.jpg` | ~300KB | DeafBlind Programs | `<img src="/themes/custom/cdrd/images/card-deafblind-programs.jpg">` |
| `card-system-engagement.jpg` | ~300KB | System Engagement | `<img src="/themes/custom/cdrd/images/card-system-engagement.jpg">` |

**CSS Already in Asset Injector:**
```css
.program-card__image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
```

---

## 📚 SECTION 4: RESOURCES SECTION

**Purpose:** Two resource cards (InfoGuides, Resource Directory)  
**CSS Class:** `.resource-card`, `.resource-card__image`  
**Background:** Dark blue section (`#252b69`)

| Image File | Size | Resource Type | HTML Usage |
|------------|------|---------------|------------|
| `resource-infoguides.jpg` | ~7MB | InfoGuides card | `<img src="/themes/custom/cdrd/images/resource-infoguides.jpg">` |
| `resource-directory.jpg` | ~7MB | Resource Directory card | `<img src="/themes/custom/cdrd/images/resource-directory.jpg">` |

**CSS Already in Asset Injector:**
```css
.resource-card__image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
```

---

## 👥 SECTION 5: ABOUT US SECTION

**Purpose:** Two about cards (Who we are, Our commitment to accessibility)  
**CSS Class:** `.about-card`, `.about-card__image`

| Image File | Size | Card Title | HTML Usage |
|------------|------|------------|------------|
| `about-us-team.jpg` | ~7MB | Who we are | `<img src="/themes/custom/cdrd/images/about-us-team.jpg">` |
| `about-accessibility.jpg` | ~7MB | Our commitment to accessibility | `<img src="/themes/custom/cdrd/images/about-accessibility.jpg">` |

**CSS Already in Asset Injector:**
```css
.about-card__image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
```

---

## 📞 SECTION 6: CONTACT BAND ("Got Question?")

**Purpose:** Pre-footer contact section  
**CSS Class:** `.homepage-section--contact`  
**Background:** Dark blue with background image

| Image File | Size | Usage | CSS Reference |
|------------|------|-------|---------------|
| `bg-got-question.jpg` | ~500KB | Contact band background | `background-image: url('/themes/custom/cdrd/images/bg-got-question.jpg')` |

**CSS Needed in Asset Injector:**
```css
.homepage-section--contact {
  background-image: url('/themes/custom/cdrd/images/bg-got-question.jpg');
  background-size: cover;
  background-position: center;
  padding: 3rem 0;
  position: relative;
}
```

---

## 🦶 SECTION 7: FOOTER

**Purpose:** Footer branding and contact info  
**CSS Class:** `.cdrd-footer`

| Image File | Size | Usage | HTML Usage |
|------------|------|-------|------------|
| `logo-cddhhdb-horizontal.png` | ~100KB | Footer logo | `<img src="/themes/custom/cdrd/images/logo-cddhhdb-horizontal.png">` |
| `icon-facebook.svg` | ~1KB | Social media icon | `<img src="/themes/custom/cdrd/images/icon-facebook.svg">` |
| `icon-youtube.svg` | ~1KB | Social media icon | `<img src="/themes/custom/cdrd/images/icon-youtube.svg">` |
| `icon-instagram.svg` | ~1KB | Social media icon | `<img src="/themes/custom/cdrd/images/icon-instagram.svg">` |
| `icon-mail.svg` | ~1KB | Contact icon | `<img src="/themes/custom/cdrd/images/icon-mail.svg">` |
| `icon-phone.svg` | ~1KB | Contact icon | `<img src="/themes/custom/cdrd/images/icon-phone.svg">` |
| `icon-linkedin.svg` | ~1KB | Social media icon (optional) | `<img src="/themes/custom/cdrd/images/icon-linkedin.svg">` |
| `icon-location.svg` | ~1KB | Contact icon (optional) | `<img src="/themes/custom/cdrd/images/icon-location.svg">` |
| `icon-fax.svg` | ~1KB | Contact icon (optional) | `<img src="/themes/custom/cdrd/images/icon-fax.svg">` |

**CSS Already in Asset Injector:**
```css
.cdrd-footer-logo img {
  max-width: 480px;
  height: auto;
}
.cdrd-footer-socials img {
  width: 24px;
  height: 24px;
}
```

---

## 📊 SUMMARY BY SECTION

| Section | Image Count | Total Size | Priority |
|---------|-------------|-----------|----------|
| Hero | 1-2 images | ~3.3MB | ⭐⭐⭐ Critical |
| Find What You Need | 0 (uses icons) | 0 | ✅ Complete |
| Programs | 6 images | ~1.8MB | ⭐⭐⭐ Critical |
| Resources | 2 images | ~14MB | ⭐⭐⭐ Critical |
| About Us | 2 images | ~14MB | ⭐⭐⭐ Critical |
| Contact Band | 1 image | ~500KB | ⭐⭐ Important |
| Footer | 1 logo + 9 icons | ~110KB | ⭐⭐ Important |
| **TOTAL** | **22 images** | **~49MB** | |

---

## 🚀 UPLOAD INSTRUCTIONS FOR TYLER

### Step 1: Upload Images
1. Extract `homepage-images.zip`
2. Upload all images to Drupal Media Library OR `/sites/default/files/`
3. Note the Drupal-assigned URL for each image

### Step 2: Provide URLs
Send Dawnena a list like:
```
hero-tem.jpg → https://cddhhdb.demo.colorado.gov/sites/default/files/hero-tem.jpg
card-coehdi.jpg → https://cddhhdb.demo.colorado.gov/sites/default/files/card-coehdi.jpg
... (etc for all 22 images)
```

### Step 3: CSS Background Images
Add these CSS rules to Asset Injector ("Global: CDRD Theme"):
- Hero background image CSS (see Section 1)
- Contact band background CSS (see Section 6)

---

## 📝 NOTES

- All images are optimized for web use
- JPG images are compressed but maintain quality
- SVG icons are scalable and lightweight
- Logo PNG has transparency preserved
- Images match Figma design specifications exactly

---

**Questions?** Contact Dawnena Key

