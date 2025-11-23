# HTML Guide for Node/9999 - Landing Page Home

**For:** Content editors with Asset Injector access only  
**Node:** `/node/9999/edit`  
**CSS:** Already added via Asset Injector ("Global: CDRD Theme")

---

## 🎯 How to Use This Guide

1. Copy the HTML snippets below
2. Paste into **Card Body** fields in your "Rows and Cards" layout
3. Images use direct paths (no Media Library needed)
4. CSS classes are already defined in Asset Injector

---

## 🎨 HERO SECTION HTML

**Location:** First Card Body in your hero row

```html
<h1 class="cdrd-hero-title">
  Colorado Division of the Deaf, Hard of Hearing, and DeafBlind
</h1>
<p class="cdrd-hero-summary">
  We serve individuals, families, providers, and partners across Colorado with accessible communication resources, services, and support.
</p>
<a href="/services" class="btn btn-primary">Explore Services</a>
```

**Note:** The hero image (`hero-tem.jpg`) needs to be added as a background image. Since you can't edit CSS directly, you may need to ask the developer to add this CSS to Asset Injector:

```css
.cdrd-hero {
  background-image: url('/themes/custom/cdrd/images/hero-tem.jpg');
  background-size: cover;
  background-position: center;
  position: relative;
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

## 📋 "FIND WHAT YOU NEED" CARDS

**Location:** Card - Icon entries (you already have 4 set up)

Your existing Card - Icon entries are perfect! They use:
- `fa-solid fa-hands-asl-interpreting` (Find Services)
- `fa-solid fa-list-dropdown` (Our Programs)
- `fa-solid fa-books` (InfoResources)
- `fa-solid fa-people-group` (About Us)

**These are already configured correctly!** No HTML needed - the Card - Icon component handles this.

---

## 🎓 OUR PROGRAMS SECTION

**Location:** New Row → Add Card - Basic

**Row Title:** "Our Programs"

**Card 1 - Communication Access Services:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-communication-access-services.jpg" alt="Communication Access Services" style="width: 100%; height: auto; object-fit: cover;">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">Communication Access Services</h3>
    <p class="program-card__summary">Interpreting, captioning, and other access services to support communication.</p>
    <a href="/programs/cas" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Card 2 - COEHDI:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-coehdi.jpg" alt="Colorado Early Hearing Detection & Intervention">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">Colorado Early Hearing Detection & Intervention (COEHDI)</h3>
    <p class="program-card__summary">Supporting families with early identification and intervention services.</p>
    <a href="/programs/coehdi" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Card 3 - Communication Technology:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-communication-technology.jpg" alt="Communication Technology and Access Program">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">Communication Technology and Access Program</h3>
    <p class="program-card__summary">Support for phones, devices, and technology that improve access.</p>
    <a href="/programs/ctap" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Card 4 - Community Relations:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-community-relations.jpg" alt="Community Relations">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">Community Relations</h3>
    <p class="program-card__summary">Building connections and partnerships across Colorado communities.</p>
    <a href="/programs/community-relations" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Card 5 - DeafBlind Programs:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-deafblind-programs.jpg" alt="DeafBlind Programs">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">DeafBlind Programs</h3>
    <p class="program-card__summary">Specialized services and support for DeafBlind individuals and families.</p>
    <a href="/programs/deafblind" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Card 6 - System Engagement:**
```html
<div class="program-card">
  <div class="program-card__image">
    <img src="/themes/custom/cdrd/images/card-system-engagement.jpg" alt="System Engagement">
  </div>
  <div class="program-card__body">
    <h3 class="program-card__title">System Engagement</h3>
    <p class="program-card__summary">Advocacy and engagement with systems and institutions across Colorado.</p>
    <a href="/programs/system-engagement" class="btn btn-primary">Learn More</a>
  </div>
</div>
```

**Important:** Wrap all program cards in a container:
```html
<div class="cdrd-program-grid">
  <!-- Paste all 6 cards here -->
</div>
```

---

## 📚 RESOURCES SECTION

**Location:** New Row → Add Card - Basic

**Row Title:** "Resources"  
**Row Background Color:** Set to dark blue (`#252b69`)

**Card 1 - InfoGuides:**
```html
<article class="resource-card">
  <div class="resource-card__image">
    <img src="/themes/custom/cdrd/images/resource-infoguides.jpg" alt="InfoGuides" style="width: 100%; height: auto;">
  </div>
  <div class="resource-card__body">
    <h3 class="resource-card__title">InfoGuides</h3>
    <p class="resource-card__summary">Published by the Division, InfoGuides offer quick access to frequently requested information and resources. They're updated regularly, and we welcome corrections or new guide ideas.</p>
    <a href="/resources/infoguides" class="btn btn-primary">Learn More</a>
  </div>
</article>
```

**Card 2 - Resource Directory:**
```html
<article class="resource-card">
  <div class="resource-card__image">
    <img src="/themes/custom/cdrd/images/resource-directory.jpg" alt="Resource Directory" style="width: 100%; height: auto;">
  </div>
  <div class="resource-card__body">
    <h3 class="resource-card__title">Resource Directory</h3>
    <p class="resource-card__summary">We maintain a directory of resources for the Colorado communities we serve. These resources and services are for deaf, hard of hearing, and deafblind individuals, and the people who live and work with them.</p>
    <a href="/resources/directory" class="btn btn-primary">Learn More</a>
  </div>
</article>
```

**Wrap both cards:**
```html
<div class="cdrd-resources-grid">
  <!-- Paste both cards here -->
</div>
```

---

## 👥 ABOUT US SECTION

**Location:** New Row → Add Card - Basic

**Row Title:** "About Us"

**Card 1 - Who we are:**
```html
<article class="about-card">
  <div class="about-card__image">
    <img src="/themes/custom/cdrd/images/about-us-team.jpg" alt="CDDHHDB team members" style="width: 100%; height: auto; object-fit: cover;">
  </div>
  <div class="about-card__body">
    <h3 class="about-card__title">Who we are</h3>
    <p class="about-card__summary">Our team includes Deaf, hard of hearing, DeafBlind, and hearing staff who partner with agencies, providers, and community members across Colorado.</p>
    <a href="/about-us" class="btn btn-primary">Learn more about CDDHHDB</a>
  </div>
</article>
```

**Card 2 - Our commitment to accessibility:**
```html
<article class="about-card">
  <div class="about-card__image">
    <img src="/themes/custom/cdrd/images/about-accessibility.jpg" alt="ASL interpreter signing" style="width: 100%; height: auto; object-fit: cover;">
  </div>
  <div class="about-card__body">
    <h3 class="about-card__title">Our commitment to accessibility</h3>
    <p class="about-card__summary">We center language and communication access in everything we do—from interpreters and captioning to technology, education, and policy work.</p>
    <a href="/accessibility" class="btn btn-primary">Read our accessibility commitment</a>
  </div>
</article>
```

**Wrap both cards:**
```html
<div class="about-grid">
  <!-- Paste both cards here -->
</div>
```

---

## 📞 CONTACT BAND ("Got Question?")

**Location:** New Row → Add Card - Basic

**Row Title:** (leave empty or "Contact")  
**Row Background Color:** Set to dark blue (`#252b69`)

**Card Body:**
```html
<div class="homepage-section--contact">
  <div class="contact-band">
    <div class="contact-band__content">
      <h2 class="contact-band__title">Need help or have a question?</h2>
      <p class="contact-band__summary">We're here to help. Reach out to our team for support, information, or to get connected with resources.</p>
    </div>
    <div class="contact-band__actions">
      <a href="tel:+1-303-866-4824" class="contact-band__phone" style="display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; margin-bottom: 0.5rem;">
        <img src="/themes/custom/cdrd/images/icon-phone.svg" alt="" style="width: 20px; height: 20px;">
        303-866-4824
      </a>
      <a href="mailto:office.cddhhdb@state.co.us" class="contact-band__phone" style="display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; margin-bottom: 1rem;">
        <img src="/themes/custom/cdrd/images/icon-mail.svg" alt="" style="width: 20px; height: 20px;">
        office.cddhhdb@state.co.us
      </a>
      <a href="/contact" class="btn btn-primary">Contact Us</a>
    </div>
  </div>
</div>
```

**Note:** The background image (`bg-got-question.jpg`) needs CSS. Ask developer to add to Asset Injector:
```css
.homepage-section--contact {
  background-image: url('/themes/custom/cdrd/images/bg-got-question.jpg');
  background-size: cover;
  background-position: center;
  padding: 3rem 0;
}
```

---

## 🦶 FOOTER SECTION

**Location:** New Row → Add Card - Basic

**Row Title:** (leave empty)

**Card Body:**
```html
<footer class="cdrd-footer">
  <div class="cdrd-footer-content" style="display: flex; gap: 136px; align-items: flex-start; margin-bottom: 1.5rem;">
    
    <!-- Logo -->
    <div class="cdrd-footer-logo">
      <img src="/themes/custom/cdrd/images/logo-cddhhdb-horizontal.png" alt="CDDHHDB Logo" style="max-width: 480px; height: auto;">
    </div>

    <!-- Contact Info -->
    <div class="cdrd-footer-contact" style="display: flex; flex-direction: column; gap: 26px; width: 320px;">
      <h5 style="margin: 0; font-family: var(--font-heading); font-size: var(--font-size-h5); color: var(--color-text-primary);">Contact Us</h5>
      <div class="cdrd-footer-contact-item" style="display: flex; gap: 10px; align-items: center;">
        <img src="/themes/custom/cdrd/images/icon-phone.svg" alt="" style="width: 16px; height: 16px;">
        <a href="tel:+1-303-866-4824" style="color: var(--color-text-gray); text-decoration: none;">303-866-4824</a>
      </div>
      <div class="cdrd-footer-contact-item" style="display: flex; gap: 10px; align-items: center;">
        <img src="/themes/custom/cdrd/images/icon-mail.svg" alt="" style="width: 16px; height: 16px;">
        <a href="mailto:office.cddhhdb@state.co.us" style="color: var(--color-text-gray); text-decoration: none;">office.cddhhdb@state.co.us</a>
      </div>
    </div>

    <!-- Links -->
    <div class="cdrd-footer-links" style="display: flex; flex-direction: column; gap: 14px; width: 280px;">
      <a href="/about-us" style="color: var(--color-text-primary); text-decoration: none;">About Us</a>
      <a href="/programs" style="color: var(--color-text-primary); text-decoration: none;">Programs</a>
      <a href="/resources" style="color: var(--color-text-primary); text-decoration: none;">Resources</a>
      <a href="/contact" style="color: var(--color-text-primary); text-decoration: none;">Contact</a>
    </div>

    <!-- Social Media -->
    <div class="cdrd-footer-socials" style="display: flex; gap: 20px; align-items: center;">
      <a href="https://facebook.com/cddhhdb" aria-label="Facebook">
        <img src="/themes/custom/cdrd/images/icon-facebook.svg" alt="Facebook" style="width: 24px; height: 24px;">
      </a>
      <a href="https://youtube.com/cddhhdb" aria-label="YouTube">
        <img src="/themes/custom/cdrd/images/icon-youtube.svg" alt="YouTube" style="width: 24px; height: 24px;">
      </a>
      <a href="https://instagram.com/cddhhdb" aria-label="Instagram">
        <img src="/themes/custom/cdrd/images/icon-instagram.svg" alt="Instagram" style="width: 24px; height: 24px;">
      </a>
    </div>

  </div>

  <!-- Copyright -->
  <div class="cdrd-footer-copyright" style="border-top: 1px solid var(--color-border-gray); padding: 20px 0; display: flex; justify-content: space-between;">
    <p style="margin: 0; color: var(--color-text-gray); font-size: var(--font-size-tag);">&copy; 2025 Colorado Division for the Deaf, Hard of Hearing, and DeafBlind. All rights reserved.</p>
  </div>
</footer>
```

---

## 📝 Important Notes

### Image Paths
All images use this path format:
```
/themes/custom/cdrd/images/[filename]
```

If images don't load, verify:
1. Images exist in `/web/themes/custom/cdrd/images/`
2. File permissions are correct
3. Path matches your Drupal installation

### CSS Classes
All CSS classes are already defined in your Asset Injector CSS:
- `.cdrd-hero-title`, `.cdrd-hero-summary`
- `.program-card`, `.program-card__image`, `.program-card__body`
- `.resource-card`, `.resource-card__image`, `.resource-card__body`
- `.about-card`, `.about-card__image`, `.about-card__body`
- `.btn`, `.btn-primary`
- `.cdrd-footer`, `.cdrd-footer-content`, etc.

### Row Settings
- **Programs Row:** Background color = light gray (`#f9fafb`) or white
- **Resources Row:** Background color = dark blue (`#252b69`)
- **About Row:** Background color = white
- **Contact Row:** Background color = dark blue (`#252b69`)

### Section Headers
Add section headers using Card - Basic with just text:
```html
<header class="section-header">
  <h2 class="section-title">Our Programs</h2>
  <p class="section-intro">We offer a range of services designed to support Colorado's deaf, hard of hearing, and deafblind communities.</p>
</header>
```

---

## ✅ Quick Checklist

- [ ] Hero section HTML added
- [ ] "Find what you need" cards configured (already done!)
- [ ] Programs section with 6 cards added
- [ ] Resources section with 2 cards added
- [ ] About section with 2 cards added
- [ ] Contact band added
- [ ] Footer added
- [ ] All image paths verified
- [ ] CSS is loading (check Asset Injector)

---

## 🆘 Troubleshooting

**Images not showing:**
- Check path: `/themes/custom/cdrd/images/[filename]`
- Verify file exists on server
- Check browser console for 404 errors

**Styles not applying:**
- Verify Asset Injector CSS is enabled
- Check that CSS classes match exactly
- Ask developer to clear cache

**Layout broken:**
- Make sure container divs are included (`.cdrd-program-grid`, `.cdrd-resources-grid`, `.about-grid`)
- Check that CSS is loading
- Verify row background colors are set

---

**You're all set!** Copy and paste these HTML snippets into your Card Body fields. 🎉

