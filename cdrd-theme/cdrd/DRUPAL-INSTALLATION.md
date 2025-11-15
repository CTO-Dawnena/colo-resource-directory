# CDRD Theme - Drupal Installation & Testing Guide

## Quick Installation Steps

### 1. Copy Theme to Drupal
Copy the `cdrd` folder to your Drupal installation:
```bash
# From your repo root
cp -r cdrd-theme/cdrd /path/to/drupal/web/themes/custom/
```

### 2. Clear Cache & Enable Theme
```bash
drush cr
drush theme:enable cdrd
drush config-set system.theme default cdrd -y
drush cr
```

Or via Drupal Admin UI:
- Go to `/admin/appearance`
- Find "CDRD Theme" and click "Install and set as default"
- Clear cache: `/admin/config/development/performance` → "Clear all caches"

## Testing Checklist

### ✅ Header
- [ ] Top bar shows phone and email with icons
- [ ] Logo displays correctly
- [ ] Navigation menu appears and is styled properly

### ✅ Homepage Sections
- [ ] Hero section displays with background image
- [ ] "Our Programs" section shows program cards
- [ ] "Resources" section has dark blue background with resource cards
- [ ] "About Us" section displays two cards side-by-side
- [ ] "Need help?" section (pre-footer) shows with dark background

### ✅ Footer
- [ ] Footer displays logo, contact info, links, and social icons
- [ ] Copyright text appears at bottom

### ✅ Typography
- [ ] Headings use "Crete Round" font
- [ ] Body text uses "Inter" font
- [ ] Font sizes match Figma design

### ✅ Colors
- [ ] Primary blue: #252b69
- [ ] Primary yellow: #fed107
- [ ] Buttons are yellow with dark blue text

### ✅ Images
- [ ] All images load correctly from `/themes/custom/cdrd/images/`
- [ ] Program card images display
- [ ] Hero image displays
- [ ] Resource images display
- [ ] About Us images display
- [ ] Icons display (phone, mail, social media)

## Common Issues & Fixes

### Images Not Loading
- Check that images are in `/web/themes/custom/cdrd/images/`
- Verify file permissions: `chmod 644 images/*`
- Clear Drupal cache: `drush cr`

### CSS Not Loading
- Check `cdrd.libraries.yml` is correct
- Verify CSS files are in `/web/themes/custom/cdrd/css/`
- Clear cache: `drush cr` or via admin UI

### Theme Not Appearing
- Check `cdrd.info.yml` syntax is correct
- Verify theme is in `/web/themes/custom/` (not `/web/themes/contrib/`)
- Check Drupal version compatibility (^10 || ^11)

### Fonts Not Loading
- Check internet connection (Google Fonts loads from CDN)
- Verify `@import` in `typography.css` is correct
- Check browser console for font loading errors

## Next Steps After Testing

1. **Configure Blocks**: Set up blocks in Drupal admin for:
   - Header navigation menu
   - Footer content (contact info, links, social media)
   - Homepage sections (programs, resources, about)

2. **Content Types**: Ensure you have:
   - Program content type
   - Resource content type
   - Paragraph type for cards

3. **Views**: Create Views for:
   - Programs grid
   - Resources grid

4. **Image Fields**: Configure image fields to use images from Media Library

## Need Help?

When you come back, we can:
- Fix any styling issues
- Set up Drupal blocks and regions
- Configure content types and fields
- Create Views for dynamic content
- Add any missing components

