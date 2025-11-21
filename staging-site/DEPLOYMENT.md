# Deployment Guide

This static site can be deployed to any hosting service that supports static HTML files.

## Quick Deploy Options

### Option 1: GitHub Pages (Free)

1. Create a new GitHub repository (or use existing)
2. Push the `staging-site` folder contents to the repository:
   ```bash
   cd staging-site
   git init
   git add .
   git commit -m "Initial staging site"
   git branch -M main
   git remote add origin https://github.com/[username]/[repo-name].git
   git push -u origin main
   ```
3. Go to repository Settings > Pages
4. Under "Source", select "Deploy from a branch"
5. Choose branch: `main` and folder: `/ (root)`
6. Click Save
7. Your site will be live at: `https://[username].github.io/[repo-name]`

### Option 2: Netlify Drop (Easiest - No Account Needed)

1. Go to [app.netlify.com/drop](https://app.netlify.com/drop)
2. Drag and drop the entire `staging-site` folder
3. Your site is live immediately with a random URL
4. You can rename it in the Netlify dashboard

### Option 3: Netlify (With Account)

1. Sign up at [netlify.com](https://netlify.com)
2. Click "Add new site" > "Deploy manually"
3. Drag and drop the `staging-site` folder
4. Your site is live
5. Go to Site settings > Change site name to customize URL

### Option 4: Vercel

1. Install Vercel CLI: `npm i -g vercel`
2. In the `staging-site` directory:
   ```bash
   vercel
   ```
3. Follow the prompts
4. Your site will be deployed

### Option 5: Surge.sh

1. Install Surge: `npm install -g surge`
2. In the `staging-site` directory:
   ```bash
   surge
   ```
3. Follow prompts to create account and deploy

## Testing Locally

Before deploying, test locally:

```bash
cd staging-site

# Python 3
python -m http.server 8000

# Python 2
python -m SimpleHTTPServer 8000

# Node.js (if you have http-server)
npx http-server

# PHP
php -S localhost:8000
```

Then visit `http://localhost:8000` in your browser.

## Custom Domain

Most hosting services allow you to add a custom domain:

- **GitHub Pages**: Settings > Pages > Custom domain
- **Netlify**: Site settings > Domain management > Add custom domain
- **Vercel**: Project settings > Domains > Add domain

## Updating the Site

1. Make changes to `index.html` or `css/cdrd-combined.css`
2. Commit and push (if using Git)
3. Or drag and drop again (if using Netlify Drop)

## File Structure

```
staging-site/
├── index.html          # Main homepage
├── css/
│   └── cdrd-combined.css  # All styles
├── images/            # All images
│   ├── hero-tem.jpg
│   ├── bg-got-question.jpg
│   ├── card-*.jpg
│   └── ...
├── README.md
└── DEPLOYMENT.md     # This file
```

## Notes

- All paths are relative, so the site works anywhere
- No build process required - just upload files
- No server-side code needed
- Works offline (once loaded)

