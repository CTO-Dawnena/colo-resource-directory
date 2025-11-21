# GitHub Pages Setup for Existing Repo

Your staging site is ready to deploy using GitHub Pages from your existing repository.

## Option 1: Deploy from `/staging-site` folder (Recommended)

GitHub Pages can serve from a subdirectory. Here's how:

### Step 1: Commit the staging-site folder

```bash
cd /Users/keymuth/colo-resource-directory
git add staging-site/
git commit -m "Add static staging site"
git push origin main
```

### Step 2: Enable GitHub Pages

1. Go to your repo: https://github.com/dozanu/colo-resource-directory
2. Click **Settings** tab
3. Scroll to **Pages** section (left sidebar)
4. Under **Source**, select:
   - **Deploy from a branch**
   - Branch: `main`
   - Folder: `/ (root)` or `/docs` (if you move it)
5. Click **Save**

### Step 3: Configure GitHub Actions (for subdirectory)

Since your site is in a subdirectory, create `.github/workflows/pages.yml`:

```yaml
name: Deploy GitHub Pages

on:
  push:
    branches:
      - main

permissions:
  contents: read
  pages: write
  id-token: write

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Setup Pages
        uses: actions/configure-pages@v3
      - name: Copy staging-site to root
        run: |
          cp -r staging-site/* ${{ github.workspace }}/_site/ || mkdir -p ${{ github.workspace }}/_site && cp -r staging-site/* ${{ github.workspace }}/_site/
      - name: Upload artifact
        uses: actions/upload-pages-artifact@v2
        with:
          path: '_site'
      - name: Deploy to GitHub Pages
        id: deployment
        uses: actions/deploy-pages@v2
```

## Option 2: Use gh-pages branch (Simpler)

Create a separate branch that only contains the staging site:

```bash
cd /Users/keymuth/colo-resource-directory/staging-site
git checkout --orphan gh-pages
git add .
git commit -m "Initial staging site"
git push origin gh-pages
```

Then in GitHub Settings > Pages:
- Source: Deploy from a branch
- Branch: `gh-pages`
- Folder: `/ (root)`

Your site will be at: `https://dozanu.github.io/colo-resource-directory/`

## Option 3: Move to `/docs` folder (Easiest)

GitHub Pages can serve from `/docs` folder automatically:

```bash
cd /Users/keymuth/colo-resource-directory
mv staging-site docs
git add docs/
git commit -m "Add staging site to docs folder for GitHub Pages"
git push origin main
```

Then in GitHub Settings > Pages:
- Source: Deploy from a branch
- Branch: `main`
- Folder: `/docs`

## Recommended: Option 3 (docs folder)

This is the simplest approach. Just rename `staging-site` to `docs` and enable Pages.

Your site URL will be:
**https://dozanu.github.io/colo-resource-directory/**

