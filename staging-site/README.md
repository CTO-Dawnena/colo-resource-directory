# CDDHHDB Staging Site

Static HTML/CSS staging site for the Colorado Division for the Deaf, Hard of Hearing, and DeafBlind website redesign.

## Structure

```
staging-site/
├── index.html          # Homepage
├── css/
│   └── cdrd-combined.css  # All styles
├── images/            # All images from Figma
└── README.md          # This file
```

## Local Development

1. Open `index.html` in a web browser
2. Or use a local server:
   ```bash
   # Python 3
   python -m http.server 8000
   
   # Node.js (if you have http-server installed)
   npx http-server
   ```
3. Visit `http://localhost:8000`

## Deployment Options

### GitHub Pages

1. Create a new GitHub repository
2. Push this folder to the repository
3. Go to Settings > Pages
4. Select source branch (usually `main`)
5. Your site will be live at `https://[username].github.io/[repo-name]`

### Netlify

1. Go to [netlify.com](https://netlify.com)
2. Drag and drop the `staging-site` folder
3. Your site will be live immediately with a random URL
4. You can add a custom domain later

### Vercel

1. Install Vercel CLI: `npm i -g vercel`
2. Run `vercel` in the `staging-site` directory
3. Follow the prompts
4. Your site will be deployed

## Notes

- All image paths are relative (`images/...`)
- CSS is self-contained in `cdrd-combined.css`
- No JavaScript dependencies required
- Fully static - no server-side processing needed

## Updating Content

- Edit `index.html` directly
- CSS changes go in `css/cdrd-combined.css`
- Add new images to `images/` folder
- Use relative paths for all assets

