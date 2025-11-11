# COLO Project - Repository Setup Guide

**Project:** Colorado Resource Directory (Drupal CMS)  
**Source:** Extracted from previous developer's archive  
**Status:** Needs new GitHub repository

---

## Project Overview

The COLO project is a Drupal-based resource directory for Colorado services, including:
- **Programs** (COEHDI, CAS, CTAP, etc.)
- **Service Providers** (interpreters, interveners, SSPs, etc.)
- **Resources** (guides, documents, links)

---

## Repository Structure

```
colo-repo/
├── README.md                    # This file
├── full-archive-11-10-2025.tar.gz  # Complete Drupal backup
├── before-drupal_home-resources/    # Source assets (HTML, CSS, images)
│   ├── assets/
│   │   ├── fonts/
│   │   ├── icons/
│   │   └── images/
│   ├── css/
│   └── index.html
└── DEPLOYMENT.md                # Deployment instructions
```

---

## Key Components

### 1. Drupal Archive (`full-archive-11-10-2025.tar.gz`)

Contains:
- **code/**: Drupal codebase (includes `composer.json` for dependencies)
- **database/**: SQL database dump with configuration and content
- **files/**: Uploaded files and Asset Injector compiled files
- **MANIFEST.yml**: DDEV project manifest

### 2. Source Assets (`before-drupal_home-resources/`)

Raw files used as "source of truth" before importing into Drupal:
- HTML templates
- CSS files
- Images (PNG files)
- Fonts (WOFF files)
- Icons (SVG files)

---

## Content Structure

### Taxonomies (Categories)
- **Communication Modality**: Cued Language/Speech, English, Haptics, Protactile, Sign Language, etc.
- **Identity**: Deaf, Hearing
- **Location**: Colorado Springs, Commerce City, Denver, Ft. Collins, Glenwood Springs
- **Service Provider Type**: Agency, Individual, Wireless Service Provider
- **Service Type**: CART, Interpreting, Intervener, O&M, SSP

### Content Types

#### Programs (`/admin/structure/types/manage/program`)
- Contact Email
- Featured Image
- Long Description
- Short Description
- Shortname
- Subpages

**Example Programs:**
- COEHDI (Colorado Early Hearing Detection and Intervention)
- CAS (Colorado Association of the Deaf)
- CTAP (Colorado Telecommunications Access Program)

#### Service Providers (`/admin/structure/types/manage/service_provider`)
- Address
- Communication Modalities (taxonomy reference)
- Email
- Identity (taxonomy reference)
- Location (taxonomy reference)
- Phone
- Service Provider Type (taxonomy reference)
- Service Type (taxonomy reference)
- Website

### Views
- **Programs grid block**: `/admin/structure/views/view/programs`
- **Program pages**: `/admin/structure/views/view/program_page`
- **Service Provider grid**: `/admin/structure/views/view/service_providers`

### Global Blocks
- Header (contact banner, logo, primary nav)
- Pre-Footer ("Need help or have a question" block)
- Footer (logo, links, socials)

---

## Deployment Information

### Current Staging
- **URL**: `https://drupal-us4ck4c0c4ccg480k0g4w484.coolify.dozanuserver.com/admin/index`
- **Platform**: Coolify (self-hosted on AWS EC2)
- **Project Link**: `https://coolify.dozanuserver.com/project/nkcskcgokoos04coc044ok0o/environment/zgsowkccs84coc0g88040k0o`
- **Service Link**: `https://coolify.dozanuserver.com/project/nkcskcgokoos04coc044ok0o/environment/zgsowkccs84coc0g88040k0o/service/us4ck4c0c4ccg480k0g4w484`

### Admin Credentials
- **Owner Account**: `hello@dozanu.com`
- (Credentials stored in Coolify platform)

---

## Development Approach

### No Custom Module
- Tyler CO did not want to support custom modules
- Uses existing Drupal modules: **Webform**, **Asset Injector**
- Content created via UI: Content Types, Blocks, Views

### Asset Injector
- CSS files managed via `/admin/config/development/asset-injector/css`
- Named with prefixes: "Component:", "Global:", "Page:"
- Visibility settings configured per injector

### Views Configuration
- Fields marked as "hidden"
- Custom Twig HTML with classnames
- CSS applied via Asset Injector
- Filter criteria can be exposed to visitors

---

## Future Enhancements (Not Implemented)

### Vendor Process
- Use Webform module for automated workflows
- Email notifications and reminders
- Checklists for completion tracking
- File security for document exchange

### Resources Content Type
- Resource Type (internal, guide, etc.)
- Title, Description, URL
- Related Programs filter
- Dynamic display on Program pages

---

## Restoration Process

To restore from archive:

1. **Extract archive:**
   ```bash
   tar -xzf full-archive-11-10-2025.tar.gz
   ```

2. **Restore database:**
   - Import SQL dump from `database/` folder
   - Configure database connection in Drupal settings

3. **Restore files:**
   - Copy `files/` folder to Drupal's files directory
   - Set proper permissions

4. **Install dependencies:**
   ```bash
   cd code/
   composer install
   ```

5. **Configure Drupal:**
   - Update `settings.php` with database credentials
   - Clear cache: `drush cr`
   - Run updates: `drush updb`

---

## Notes

- **DDEV**: The archive includes a MANIFEST.yml that DDEV can use to recreate the project
- **Source Assets**: The `before-drupal_home-resources/` folder contains original design files that were imported into Drupal
- **Content Management**: All content is managed through Drupal UI, not custom code
- **Styling**: CSS is injected via Asset Injector module, not in theme files

---

## Next Steps

1. ✅ Create new GitHub repository for COLO project
2. ✅ Upload archive and source files
3. ✅ Document deployment process
4. ✅ Set up access for Colorado team
5. ⚠️ Review vendor process requirements
6. ⚠️ Plan resources content type implementation

---

**Source:** Extracted from previous developer's knowledge transfer archive  
**Date:** November 11, 2025

