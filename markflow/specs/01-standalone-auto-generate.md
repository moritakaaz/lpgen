# Spec 01. Server auto generate

Purpose. This spec records the server auto-generate behavior that shipped with the first public release.
Read when. You change deploy behavior, storage paths, or rewrite rules.
Do not read when. You only change page content or templates.

## Status

Done

## Problem

Local mode forces the owner to copy exported folders to the website by hand after every change. With Array-driven work this copy step repeats many times and invites mistakes.

## Requirement

- There is no export feature. The Generate tab and the Generate Sekarang button drive publishing.
- Valid changes auto-generate after a short delay when the auto toggle is on.
- Generated files live in hidden storage inside the document root. Public URLs stay at `domain.com/slug/` and `domain.com/slug/amp/` through internal rewrites.
- CMS presets set the storage folder and placement guidance for WordPress, Joomla, Drupal, Laravel, CodeIgniter, Magento, OpenCart, PrestaShop, and plain PHP.
- Apache and LiteSpeed merge the marked rewrite block automatically with a dated backup. Nginx and IIS receive generated snippet files for manual merging.
- Deploy rejects storage outside the document root and never overwrites application files such as `index.php`.

## Acceptance

- A WordPress simulation serves `/beranda/` with status 200 from `wp-content/uploads/lpgen-pages` while the root has no `beranda` folder.
- A mobile user agent gets a 302 to `/beranda/amp/` and the AMP page returns 200.
- A Laravel simulation serves `/beranda/` from `public/lpgen-pages` and the app route `/dashboard` still reaches the front controller.
- Editing a page title updates the generated file without any manual copy step.

## Implementation

- `generator.php` holds the deploy endpoint, storage resolution, rewrite block builders, and the Generate UI.
- The standalone package is the same code with the flag set to `true`.
- `docs/STANDALONE.md` documents presets, server support, and written files.

## Evidence

- WordPress simulation. Auto generate wrote 5 files to hidden storage. Apache served desktop 200, mobile 302 with Vary header, AMP 200, and `sitemap-lp.xml` 200.
- Laravel simulation. Preset switch set storage to `../lpgen-pages`. Apache served `/beranda/` 200 and `/dashboard` through the front controller.
- Joomla simulation. Preset switch set storage to `../media/lpgen-pages` and the block merged above the Joomla rules.
- Browser checks. The tour runs 17 steps and the checklist ticks the preset item after a preset change.

## Tests

- PHP lint on `generator.php` and `sitemap-generator.php` stays clean.
- The embedded JavaScript passes `node --check` after extraction from the rendered page.
- Headless Chromium drives the real UI. Tour steps, preset switch, auto generate, and checklist ticks are asserted in the page.
- Apache 2.4 serves the simulated document roots. Desktop, mobile, AMP, sitemap, and app route responses are asserted with curl.
- The release package contains the generator, templates, samples, and docs.
