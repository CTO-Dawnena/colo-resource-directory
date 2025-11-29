# Web Accessibility Checklist (WCAG 2.1 Level AA)

This document outlines the accessibility features implemented to meet federal and state web accessibility requirements (Section 508 / WCAG 2.1 Level AA).

## ✅ Implemented Features

### 1. Keyboard Navigation
- ✅ Skip to main content link (visible on focus)
- ✅ All interactive elements are keyboard accessible
- ✅ Focus indicators with high contrast (yellow outline)
- ✅ Logical tab order throughout the site
- ✅ Keyboard shortcuts for main navigation

### 2. Screen Reader Support
- ✅ Semantic HTML5 elements (header, nav, main, footer, section)
- ✅ ARIA labels for interactive elements
- ✅ Alt text for all images (or aria-hidden for decorative images)
- ✅ Proper heading hierarchy (h1 → h2 → h3, etc.)
- ✅ ARIA landmarks (banner, navigation, main, contentinfo)
- ✅ Screen reader only content class (.sr-only)

### 3. Color Contrast
- ✅ Text meets WCAG AA contrast ratios (4.5:1 for normal text, 3:1 for large text)
- ✅ Interactive elements have sufficient contrast
- ✅ Focus indicators use high contrast yellow
- ✅ Color is not the only means of conveying information

### 4. Forms
- ✅ All form inputs have associated labels
- ✅ Required fields are clearly marked
- ✅ Error messages are clearly associated with fields
- ✅ Form validation with aria-invalid and error messages
- ✅ Form fields have proper focus states

### 5. Images
- ✅ All images have descriptive alt text
- ✅ Decorative images use alt="" and aria-hidden="true"
- ✅ Complex images have detailed descriptions
- ✅ Icons have appropriate labels

### 6. Responsive Design
- ✅ Touch targets are at least 44x44 pixels on mobile
- ✅ Content scales properly on all screen sizes
- ✅ No horizontal scrolling on mobile devices
- ✅ Text is readable without zooming (up to 200%)

### 7. Motion & Animation
- ✅ Respects prefers-reduced-motion media query
- ✅ Animations can be disabled for users who need it
- ✅ No auto-playing videos or animations

### 8. Links
- ✅ Links are clearly distinguishable from regular text
- ✅ Link text is descriptive (not "click here")
- ✅ External links are identified
- ✅ Links have focus states

### 9. Tables
- ✅ Tables have proper headers (th elements)
- ✅ Tables have captions where appropriate
- ✅ Complex tables have proper scope attributes

### 10. Language
- ✅ HTML lang attribute is set (lang="en")
- ✅ Language changes are marked with lang attribute

## 🔧 CSS Accessibility Classes

### Skip Link
```html
<a href="#main-content" class="skip-link">Skip to main content</a>
```

### Screen Reader Only
```html
<span class="sr-only">Hidden text for screen readers</span>
```

### Required Field Label
```html
<label class="required">Field Name</label>
```

### Error Message
```html
<span class="error-message" role="alert">Error text</span>
```

## 📋 HTML Structure Requirements

### Header
```html
<header role="banner">
  <nav aria-label="Main navigation">
    <!-- navigation links -->
  </nav>
</header>
```

### Main Content
```html
<main id="main-content">
  <!-- main content -->
</main>
```

### Footer
```html
<footer role="contentinfo">
  <!-- footer content -->
</footer>
```

### Forms
```html
<label for="email">Email Address <span class="required">*</span></label>
<input type="email" id="email" name="email" required aria-required="true">
<span class="error-message" id="email-error" role="alert"></span>
```

### Images
```html
<!-- Informative image -->
<img src="photo.jpg" alt="Description of the image">

<!-- Decorative image -->
<img src="decoration.jpg" alt="" role="presentation" aria-hidden="true">
```

### Buttons
```html
<button type="submit" aria-label="Submit form">Submit</button>
```

## 🧪 Testing Checklist

- [ ] Test with keyboard only (Tab, Enter, Space, Arrow keys)
- [ ] Test with screen reader (NVDA, JAWS, VoiceOver)
- [ ] Test color contrast with tools (WebAIM Contrast Checker)
- [ ] Test on mobile devices
- [ ] Test with browser zoom (up to 200%)
- [ ] Test with high contrast mode
- [ ] Test with reduced motion preferences
- [ ] Validate HTML markup
- [ ] Run automated accessibility scanner (WAVE, axe DevTools)

## 📞 Accessibility Feedback

If you encounter accessibility barriers, please contact:
- **Email:** office.cddhhdb@state.co.us
- **Phone:** 720-457-3679

## 🔗 Resources

- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [Section 508 Standards](https://www.section508.gov/)
- [WebAIM Resources](https://webaim.org/)
- [ARIA Authoring Practices](https://www.w3.org/WAI/ARIA/apg/)


