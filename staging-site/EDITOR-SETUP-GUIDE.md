# Simple Editor Setup Guide for State Content Editors

## Overview
This guide provides recommended steps for setting up a simple, user-friendly content editing system that state employees can use without technical knowledge.

---

## Option 1: Netlify CMS (Recommended - Easiest for Non-Technical Users)

### Why Netlify CMS?
- ✅ Built into Netlify (already hosting your site)
- ✅ Visual editor interface (like WordPress)
- ✅ No coding required
- ✅ Free with Netlify hosting
- ✅ Version control built-in

### Setup Steps:

#### Step 1: Create CMS Configuration File
Create a file: `staging-site/admin/config.yml`

```yaml
backend:
  name: git-gateway
  branch: main

media_folder: "staging-site/images"
public_folder: "/images"

collections:
  - name: "pages"
    label: "Pages"
    folder: "staging-site"
    create: true
    slug: "{{slug}}"
    fields:
      - {label: "Title", name: "title", widget: "string"}
      - {label: "Body", name: "body", widget: "markdown"}
      - {label: "Publish Date", name: "date", widget: "datetime"}

  - name: "programs"
    label: "Programs"
    folder: "staging-site/programs"
    create: true
    slug: "{{slug}}"
    fields:
      - {label: "Program Name", name: "title", widget: "string"}
      - {label: "Description", name: "body", widget: "markdown"}
      - {label: "Hero Image", name: "hero_image", widget: "image"}
```

#### Step 2: Add CMS HTML File
Create: `staging-site/admin/index.html`

```html
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Content Manager</title>
  <script src="https://identity.netlify.com/v1/netlify-identity-widget.js"></script>
</head>
<body>
  <script src="https://unpkg.com/netlify-cms@^2.0.0/dist/netlify-cms.js"></script>
  <script>
    if (window.netlifyIdentity) {
      window.netlifyIdentity.on("init", user => {
        if (!user) {
          window.netlifyIdentity.on("login", () => {
            document.location.href = "/admin/";
          });
        }
      });
    }
  </script>
</body>
</html>
```

#### Step 3: Enable Git Gateway in Netlify
1. Go to Netlify Dashboard → Site Settings → Identity
2. Enable Identity service
3. Enable Git Gateway
4. Add users (state employees) via Identity → Invite users

#### Step 4: Access the Editor
- Go to: `https://your-site.netlify.app/admin`
- Login with invited email
- Edit content visually

---

## Option 2: Decap CMS (Formerly Netlify CMS - Standalone)

### Setup:
1. Same as Option 1, but can be used independently
2. Better for multiple sites

---

## Option 3: Simple Markdown + GitHub Web Editor

### Why This Option?
- ✅ No additional setup needed
- ✅ Uses GitHub's built-in editor
- ✅ Simple markdown syntax
- ✅ Free

### Setup Steps:

#### Step 1: Convert Content to Markdown
Create markdown files for each page:
- `staging-site/content/index.md`
- `staging-site/content/programs.md`
- `staging-site/content/about-us.md`

#### Step 2: Create Simple Build Script
Add to `package.json`:
```json
{
  "scripts": {
    "build": "node scripts/build-pages.js"
  }
}
```

#### Step 3: Training for State Employees
**How to Edit:**
1. Go to GitHub.com
2. Navigate to your repository
3. Click on a `.md` file
4. Click "Edit" (pencil icon)
5. Make changes
6. Click "Commit changes"
7. Changes auto-deploy to Netlify

**Markdown Basics:**
```markdown
# Heading 1
## Heading 2
**Bold text**
*Italic text*
[Link text](https://url.com)
- Bullet point
```

---

## Option 4: Forestry CMS (Visual Editor)

### Why Forestry?
- ✅ Visual WYSIWYG editor
- ✅ Very user-friendly
- ✅ Free tier available
- ✅ Works with static sites

### Setup:
1. Sign up at forestry.io
2. Connect your GitHub repository
3. Configure content types
4. Share login with state employees

---

## Option 5: Simple HTML Editor (For Quick Edits)

### Create a Simple Editor Page

Create: `staging-site/editor.html`

```html
<!DOCTYPE html>
<html>
<head>
    <title>Simple Content Editor</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; }
        textarea { width: 100%; height: 400px; }
        button { padding: 10px 20px; background: #252b69; color: white; border: none; }
    </style>
</head>
<body>
    <h1>Simple Content Editor</h1>
    <p>Select a page to edit:</p>
    <select id="pageSelect">
        <option value="index.html">Homepage</option>
        <option value="about-us.html">About Us</option>
        <option value="programs.html">Programs</option>
    </select>
    <textarea id="content"></textarea>
    <button onclick="saveContent()">Save Changes</button>
    
    <script>
        // Simple editor functionality
        // Note: This would need backend integration for actual saving
    </script>
</body>
</html>
```

---

## Recommended Approach: Netlify CMS

### Why Netlify CMS is Best for State Employees:

1. **Visual Interface** - No code knowledge needed
2. **Built-in** - Already using Netlify
3. **Safe** - Changes go through Git (version control)
4. **Collaborative** - Multiple editors can work
5. **Free** - No additional costs

### Quick Start Checklist:

- [ ] Create `admin/config.yml` file
- [ ] Create `admin/index.html` file  
- [ ] Enable Netlify Identity
- [ ] Enable Git Gateway
- [ ] Add editor users
- [ ] Test editing workflow
- [ ] Train state employees (30-minute session)

### Training Materials Needed:

1. **5-minute video** showing:
   - How to login
   - How to edit a page
   - How to add images
   - How to save/publish

2. **Quick reference card** with:
   - Login URL
   - Common tasks
   - Who to contact for help

---

## Security Considerations

### For Netlify CMS:
- Only invite trusted state employees
- Use role-based permissions
- Review changes before publishing (optional workflow)
- Regular backups via Git

### For GitHub Editing:
- Limit repository access
- Use branch protection rules
- Require pull request reviews

---

## Support & Maintenance

### Recommended Support Structure:

1. **Primary Contact**: Technical lead (you)
2. **Documentation**: Keep this guide updated
3. **Training**: Quarterly refresher sessions
4. **Backup Plan**: Manual edits via GitHub if CMS is down

---

## Next Steps

1. **Choose an option** (Recommend: Netlify CMS)
2. **Set up the chosen solution**
3. **Test with 1-2 state employees**
4. **Gather feedback**
5. **Roll out to all editors**
6. **Schedule training session**

---

## Questions?

For technical setup help, contact: [Your Contact Info]
For content editing questions, contact: [State Content Lead]

---

**Last Updated**: [Current Date]
**Version**: 1.0





