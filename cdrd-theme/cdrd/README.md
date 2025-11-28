# CDRD Theme

Custom Drupal theme for the Colorado Division of the Deaf, Hard of Hearing, and DeafBlind resource directory.

## Contents

- `cdrd.info.yml` – theme definition, regions, base theme
- `cdrd.libraries.yml` – registers global CSS/JS
- `css/` – Figma-derived design tokens, typography, components, and layout
- `templates/` – Twig templates aligned to Figma page types
- `js/scripts.js` – placeholder for front-end behavior

## Installation (for State / Drupal developers)

1. Copy the `cdrd` folder into your Drupal codebase at:

   `web/themes/custom/cdrd`

2. Clear caches and enable the theme:

   ```bash
   drush cr
   drush theme:enable cdrd
   drush config-set system.theme default cdrd -y
   drush cr
