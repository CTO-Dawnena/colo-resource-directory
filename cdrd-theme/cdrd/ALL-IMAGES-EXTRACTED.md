# Image Extraction Summary

**Date:** November 21, 2025  
**Source:** Figma Master Canvas (node-id: 620-3651)  
**Total Images Extracted:** 45+ images across all pages

---

## Image Organization

### Homepage
**Location:** `/cdrd-theme/cdrd/images/`
- `hero-tem.jpg` - Main hero banner
- `bg-got-question.jpg` - Contact band background
- Program card images (6 images)
- About/Resources images (4 images)
- Footer logo and icons

**Total:** 22 images (packaged in `homepage-images.zip`)

---

### About Us Page
**Location:** `/cdrd-theme/cdrd/images/about-us/`

**Hero Images:**
- `about-us-hero.jpg` (8.7 MB)
- `about-us-hero-alt.jpg` (19 MB)

**Team Member Photos (11 images):**
- `team-trish.jpg` (62 KB)
- `team-katie.jpg` (7.1 MB)
- `team-holly.jpg` (1.3 MB)
- `team-ali.jpg` (439 KB)
- `team-christine.jpg` (84 KB)
- `team-luke.jpg` (72 KB)
- `team-joanne.jpg` (61 KB)
- `team-mandy.jpg` (67 KB)
- `team-elli.jpg` (8.4 MB)
- `team-lorri.jpg` (9.0 MB)
- `team-heather.jpg` (3.6 MB)

**Total:** 13 images

---

### Programs Page
**Location:** `/cdrd-theme/cdrd/images/programs/`

- `program-coehdi-hero.jpg` (15 MB) - COEHDI program hero
- `program-cas-hero.jpg` (1.1 MB) - Communication Access Services hero
- `program-community-relations-hero.jpg` (251 KB) - Community Relations hero
- `program-system-engagement-hero.jpg` (2.6 MB) - System Engagement hero
- `program-stay-connected-form.jpg` (5.4 MB) - Newsletter signup form image

**Total:** 5 images

---

### Vendors Page
**Location:** `/cdrd-theme/cdrd/images/vendors/`

- `vendors-hero.jpg` (1.9 MB) - Vendors page hero image

**Total:** 1 image

---

### Stay Connected Page
**Location:** `/cdrd-theme/cdrd/images/stay-connected/`

- `stay-connected-hero.jpg` (9.9 MB) - Main hero image
- `newsletter-ehdition.jpg` (12 MB) - EHDItion newsletter image
- `newsletter-newborn.jpg` (2.8 MB) - Newborn Hearing Screening newsletter image
- `community-calendar.jpg` (68 KB) - Community calendar image

**Total:** 4 images

---

## Summary by Page

| Page | Images | Total Size |
|------|--------|------------|
| Homepage | 22 | ~50 MB |
| About Us | 13 | ~50 MB |
| Programs | 5 | ~25 MB |
| Vendors | 1 | ~2 MB |
| Stay Connected | 4 | ~25 MB |
| **TOTAL** | **45+** | **~150 MB** |

---

## Distribution Options

### Option 1: Separate Zip Files by Page
- `homepage-images.zip` (already created)
- `about-us-images.zip`
- `programs-images.zip`
- `vendors-images.zip`
- `stay-connected-images.zip`

### Option 2: Master Zip File
- `all-figma-images.zip` (contains all images organized by folder)

### Option 3: Current Structure
- Images remain in organized folders
- Create zip files as needed for transfer

---

## Technical Notes

- Images are optimized for web use
- Team photos vary in size (high-resolution and optimized versions)
- Hero images range from 8-20 MB
- Program images range from 1-5 MB
- Small images and icons are optimized to under 100 KB

---

## Drupal Implementation

**Homepage:**
- Use `homepage-images.zip` for homepage assets

**Other Pages:**
- Upload images to `/sites/default/files/` or theme directory
- Update HTML snippets with Drupal-assigned URLs
- Reference images in CSS using relative paths or Drupal URLs

