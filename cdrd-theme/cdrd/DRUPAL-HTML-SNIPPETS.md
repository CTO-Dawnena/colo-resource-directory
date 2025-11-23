# Drupal HTML Snippets - Copy & Paste Ready

**Purpose:** Exact HTML code for each homepage section that you can paste into Drupal blocks/content.

**Note:** Replace `{{ directory }}` with your actual theme path or use Drupal's `{{ directory }}` variable in Twig templates.

---

## 🎯 HERO SECTION HTML

**Location:** Homepage hero block/region  
**Image:** `hero-tem.jpg`

```html
<section class="cdrd-hero">
  <div class="page-wrapper cdrd-hero__inner">
    <div class="cdrd-hero__content">
      <h1 class="cdrd-hero-title">
        Welcome to Colorado's deaf, hard of hearing, and deafblind communities!
      </h1>
      <p class="cdrd-hero-summary">
        We're glad you're here. Explore our services, programs, and resources designed with your needs in mind — and feel free to reach out with any questions!
      </p>
      <a href="/contact" class="btn btn-primary">Contact us</a>
    </div>
    <div class="cdrd-hero__image">
      <img src="/themes/custom/cdrd/images/hero-tem.jpg" alt="CDDHHDB team members" style="width: 100%; height: auto; object-fit: cover;">
    </div>
  </div>
</section>
```

**CSS Background Alternative (if using background-image):**
```html
<section class="cdrd-hero" style="background-image: url('/themes/custom/cdrd/images/hero-tem.jpg'); background-size: cover; background-position: center;">
  <div class="page-wrapper cdrd-hero__inner">
    <div class="cdrd-hero__content">
      <h1 class="cdrd-hero-title">Welcome to Colorado's deaf, hard of hearing, and deafblind communities!</h1>
      <p class="cdrd-hero-summary">We're glad you're here. Explore our services, programs, and resources designed with your needs in mind — and feel free to reach out with any questions!</p>
      <a href="/contact" class="btn btn-primary">Contact us</a>
    </div>
  </div>
</section>
```

---

## 📋 "FIND WHAT YOU NEED" SECTION HTML

**Location:** Homepage block (below hero)  
**No images needed** - text-only cards

```html
<section class="homepage-section">
  <div class="page-wrapper">
    <h2 class="section-title">Find what you need</h2>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2rem;">
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/programs/coehdi" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">My child was recently identified as deaf, hard of hearing, or deafblind</h3>
        </a>
      </div>
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/services/interpreting" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">I need an interpreter or CART provider</h3>
        </a>
      </div>
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/vendors" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">I want to become a vendor</h3>
        </a>
      </div>
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/equipment" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">Apply for equipment</h3>
        </a>
      </div>
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/training" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">Request training or outreach</h3>
        </a>
      </div>
      <div style="padding: 1.5rem; background: #f0f0f0; border-radius: 8px;">
        <a href="/contact" style="text-decoration: none; color: inherit;">
          <h3 style="margin: 0; font-size: 1.125rem;">Contact us</h3>
        </a>
      </div>
    </div>
  </div>
</section>
```

---

## 🎓 OUR PROGRAMS SECTION HTML

**Location:** Homepage programs block  
**Images:** All 6 program card images

```html
<section class="homepage-section homepage-section--programs">
  <div class="page-wrapper">
    <header class="section-header">
      <h2 class="section-title">Our Programs</h2>
      <p class="section-intro">
        We offer a range of services designed to support Colorado's deaf, hard of hearing, and deafblind communities. From communication access and technology programs to mentorship and legal support, our goal is to help you connect, participate, and thrive.
      </p>
    </header>
    <div class="cdrd-program-grid">
      
      <!-- Program Card 1: COEHDI -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-coehdi.jpg" alt="Colorado Early Hearing Detection & Intervention">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">Colorado Early Hearing Detection & Intervention (COEHDI)</h3>
          <p class="program-card__summary">
            Supporting families with early identification and intervention services for deaf and hard of hearing children.
          </p>
          <a href="/programs/coehdi" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Program Card 2: Communication Access Services -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-communication-access-services.jpg" alt="Communication Access Services">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">Communication Access Services</h3>
          <p class="program-card__summary">
            Interpreting, captioning, and other access services to support communication.
          </p>
          <a href="/programs/cas" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Program Card 3: Communication Technology -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-communication-technology.jpg" alt="Communication Technology and Access Program">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">Communication Technology and Access Program</h3>
          <p class="program-card__summary">
            Support for phones, devices, and technology that improve access.
          </p>
          <a href="/programs/ctap" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Program Card 4: Community Relations -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-community-relations.jpg" alt="Community Relations">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">Community Relations</h3>
          <p class="program-card__summary">
            Building connections and partnerships across Colorado communities.
          </p>
          <a href="/programs/community-relations" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Program Card 5: DeafBlind Programs -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-deafblind-programs.jpg" alt="DeafBlind Programs">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">DeafBlind Programs</h3>
          <p class="program-card__summary">
            Specialized services and support for DeafBlind individuals and families.
          </p>
          <a href="/programs/deafblind" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Program Card 6: System Engagement -->
      <article class="program-card">
        <div class="program-card__image">
          <img src="/themes/custom/cdrd/images/card-system-engagement.jpg" alt="System Engagement">
        </div>
        <div class="program-card__body">
          <h3 class="program-card__title">System Engagement</h3>
          <p class="program-card__summary">
            Advocacy and engagement with systems and institutions across Colorado.
          </p>
          <a href="/programs/system-engagement" class="btn btn-primary">Learn More</a>
        </div>
      </article>

    </div>
  </div>
</section>
```

---

## 📚 RESOURCES SECTION HTML

**Location:** Homepage resources block  
**Images:** `resource-infoguides.jpg`, `resource-directory.jpg`

```html
<section class="homepage-section homepage-section--resources">
  <div class="page-wrapper">
    <header class="section-header section-header--on-dark">
      <h2 class="section-title">Resources</h2>
      <p class="section-intro">
        Find brochures, how-to guides, videos, and infographics designed to help individuals, families, professionals, and vendors navigate services and communication support.
      </p>
    </header>
    <div class="cdrd-resources-grid">
      
      <!-- InfoGuides Card -->
      <article class="resource-card">
        <div class="resource-card__image">
          <img src="/themes/custom/cdrd/images/resource-infoguides.jpg" alt="InfoGuides">
        </div>
        <div class="resource-card__body">
          <h3 class="resource-card__title">InfoGuides</h3>
          <p class="resource-card__summary">
            Published by the Division, InfoGuides offer quick access to frequently requested information and resources. They're updated regularly, and we welcome corrections or new guide ideas.
          </p>
          <a href="/resources/infoguides" class="btn btn-primary">Learn More</a>
        </div>
      </article>

      <!-- Resource Directory Card -->
      <article class="resource-card">
        <div class="resource-card__image">
          <img src="/themes/custom/cdrd/images/resource-directory.jpg" alt="Resource Directory">
        </div>
        <div class="resource-card__body">
          <h3 class="resource-card__title">Resource Directory</h3>
          <p class="resource-card__summary">
            We maintain a directory of resources for the Colorado communities we serve. These resources and services are for deaf, hard of hearing, and deafblind individuals, and the people who live and work with them.
          </p>
          <a href="/resources/directory" class="btn btn-primary">Learn More</a>
        </div>
      </article>

    </div>
  </div>
</section>
```

---

## 👥 ABOUT US SECTION HTML

**Location:** Homepage about block  
**Images:** `about-us-team.jpg`, `about-accessibility.jpg`

```html
<section class="homepage-section homepage-section--about">
  <div class="page-wrapper">
    <header class="section-header">
      <h2 class="section-title">About Us</h2>
      <p class="section-intro">
        The Colorado Division for the Deaf, Hard of Hearing, and DeafBlind (CDDHHDB) provides essential services and advocacy to ensure communication access, technology support, and community resources for DHHDB individuals, their families, professionals, and community partners throughout Colorado.
      </p>
    </header>
    <div class="about-grid">
      
      <!-- About Card 1: Who we are -->
      <article class="about-card">
        <div class="about-card__image">
          <img src="/themes/custom/cdrd/images/about-us-team.jpg" alt="CDDHHDB team members">
        </div>
        <div class="about-card__body">
          <h3 class="about-card__title">Who we are</h3>
          <p class="about-card__summary">
            Our team includes Deaf, hard of hearing, DeafBlind, and hearing staff who partner with agencies, providers, and community members across Colorado.
          </p>
          <a href="/about-us" class="btn btn-primary">Learn more about CDDHHDB</a>
        </div>
      </article>

      <!-- About Card 2: Our commitment to accessibility -->
      <article class="about-card">
        <div class="about-card__image">
          <img src="/themes/custom/cdrd/images/about-accessibility.jpg" alt="ASL interpreter signing">
        </div>
        <div class="about-card__body">
          <h3 class="about-card__title">Our commitment to accessibility</h3>
          <p class="about-card__summary">
            We center language and communication access in everything we do—from interpreters and captioning to technology, education, and policy work.
          </p>
          <a href="/accessibility" class="btn btn-primary">Read our accessibility commitment</a>
        </div>
      </article>

    </div>
  </div>
</section>
```

---

## 📞 CONTACT BAND ("GOT QUESTION?") HTML

**Location:** Pre-footer block  
**Image:** `bg-got-question.jpg` (background)

```html
<section class="homepage-section homepage-section--contact">
  <div class="page-wrapper">
    <div class="contact-band">
      <div class="contact-band__content">
        <h2 class="contact-band__title">Need help or have a question?</h2>
        <p class="contact-band__summary">
          We're here to help. Reach out to our team for support, information, or to get connected with resources.
        </p>
      </div>
      <div class="contact-band__actions">
        <a href="tel:+1-303-866-4824" class="contact-band__phone">
          <img src="/themes/custom/cdrd/images/icon-phone.svg" alt="" style="width: 20px; height: 20px; margin-right: 8px;">
          303-866-4824
        </a>
        <a href="mailto:office.cddhhdb@state.co.us" class="contact-band__phone">
          <img src="/themes/custom/cdrd/images/icon-mail.svg" alt="" style="width: 20px; height: 20px; margin-right: 8px;">
          office.cddhhdb@state.co.us
        </a>
        <a href="/contact" class="btn btn-primary">Contact Us</a>
      </div>
    </div>
  </div>
</section>
```

**Note:** The background image is applied via CSS in `cdrd-combined.css`:
```css
.homepage-section--contact {
  background-image: url('../images/bg-got-question.jpg');
  background-size: cover;
  background-position: center;
}
```

---

## 🦶 FOOTER HTML

**Location:** Footer block/region  
**Images:** `logo-cddhhdb-horizontal.png`, social icons

```html
<footer class="cdrd-footer">
  <div class="page-wrapper">
    <div class="cdrd-footer-content">
      
      <!-- Footer Logo -->
      <div class="cdrd-footer-logo">
        <img src="/themes/custom/cdrd/images/logo-cddhhdb-horizontal.png" alt="CDDHHDB Logo" style="max-width: 480px; height: auto;">
      </div>

      <!-- Footer Contact Info -->
      <div class="cdrd-footer-contact">
        <h5>Contact Us</h5>
        <div class="cdrd-footer-contact-item">
          <img src="/themes/custom/cdrd/images/icon-phone.svg" alt="" style="width: 16px; height: 16px;">
          <a href="tel:+1-303-866-4824">303-866-4824</a>
        </div>
        <div class="cdrd-footer-contact-item">
          <img src="/themes/custom/cdrd/images/icon-mail.svg" alt="" style="width: 16px; height: 16px;">
          <a href="mailto:office.cddhhdb@state.co.us">office.cddhhdb@state.co.us</a>
        </div>
        <div class="cdrd-footer-contact-item">
          <img src="/themes/custom/cdrd/images/icon-location.svg" alt="" style="width: 16px; height: 16px;">
          <p>Address line here</p>
        </div>
      </div>

      <!-- Footer Links -->
      <div class="cdrd-footer-links">
        <a href="/about-us">About Us</a>
        <a href="/programs">Programs</a>
        <a href="/resources">Resources</a>
        <a href="/contact">Contact</a>
        <a href="/accessibility">Accessibility</a>
      </div>

      <!-- Footer Social Media -->
      <div class="cdrd-footer-socials">
        <a href="https://facebook.com/cddhhdb" aria-label="Facebook">
          <img src="/themes/custom/cdrd/images/icon-facebook.svg" alt="Facebook" style="width: 24px; height: 24px;">
        </a>
        <a href="https://youtube.com/cddhhdb" aria-label="YouTube">
          <img src="/themes/custom/cdrd/images/icon-youtube.svg" alt="YouTube" style="width: 24px; height: 24px;">
        </a>
        <a href="https://instagram.com/cddhhdb" aria-label="Instagram">
          <img src="/themes/custom/cdrd/images/icon-instagram.svg" alt="Instagram" style="width: 24px; height: 24px;">
        </a>
        <a href="https://linkedin.com/company/cddhhdb" aria-label="LinkedIn">
          <img src="/themes/custom/cdrd/images/icon-linkedin.svg" alt="LinkedIn" style="width: 24px; height: 24px;">
        </a>
      </div>

    </div>

    <!-- Footer Copyright -->
    <div class="cdrd-footer-copyright">
      <p>&copy; 2025 Colorado Division for the Deaf, Hard of Hearing, and DeafBlind. All rights reserved.</p>
    </div>

  </div>
</footer>
```

---

## 📝 Usage Notes

1. **Replace Image Paths:** Change `/themes/custom/cdrd/images/` to your actual theme path or use Drupal's `{{ directory }}` variable in Twig templates.

2. **Update Links:** Replace placeholder URLs (`/programs/coehdi`, `/contact`, etc.) with your actual Drupal paths.

3. **Add Alt Text:** Always include descriptive alt text for images (accessibility requirement).

4. **Test Responsive:** These snippets use CSS classes that are responsive. Test on mobile devices.

5. **Drupal Blocks:** Paste these into Drupal blocks with "Full HTML" text format enabled.

---

## 🔗 Related Documentation

- See `IMAGE-USAGE-GUIDE.md` for detailed image specifications
- See `DRUPAL-INSTALLATION.md` for theme setup
- See `cdrd-combined.css` for all CSS classes used above

