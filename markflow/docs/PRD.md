# PRD.md

Purpose. This file explains what lpgen is for, who uses it, and what it must do.
Read when. You start a new feature or check if a feature still fits the vision.
Do not read when. You need code detail. Open a spec in `specs` instead.

## Vision

LP Generator helps a small team publish many landing pages without hand-writing HTML for each one. The team fills one workspace with page data, checks a live preview, and ships pages through an automatic deploy on the target website. The tool keeps SEO basics, AMP output, and safety checks in one place so a page is hard to publish wrong.

## Language

- Conversation language. Indonesian.
- Docs language. English.
- Code language. English names and identifiers. User-facing UI text stays Indonesian.

## Users

- The site owner. Needs fast page creation from keyword lists and Markdown files filled by an AI agent.
- Team members. Need an interactive tour and a practice checklist so they learn the tool by doing, not by reading a long manual.
- The maintainer. Needs one PHP file that is easy to audit, with templates and samples kept as plain editable files.

## Features

- One-screen workspace with page list, live preview, and tabbed inspector.
- Three landing page templates with matching AMP versions and a welcome popup.
- Square-first image slots with in-browser compression.
- Per-page SEO tools. Target keyword, density meter, canonical editor, internal links.
- Bulk input. Markdown import for AI agents, CSV samples, five-file datasets, sitemap import, and an Array tab for keyword phrase lists.
- Pre-publish safety scan that blocks spintax, cloaking strings, hidden links, and injected rating schema.
- Mobile to AMP routing with Apache and Nginx snippets.
- Server deployment with auto-generate. Pages auto-generate into hidden storage and are served at clean URLs through rewrites.
- Backup export for future needs. ZIP download, output folder, and single-page HTML download or copy stay available next to auto-generate.
- CMS presets for WordPress, Joomla, Drupal, Laravel, CodeIgniter, Magento, OpenCart, PrestaShop, and plain PHP.
- Interactive tutorial. Spotlight tour, practice checklist, and a written guide inside the app.
- Login with first-run password setup and no default password.

## Out of scope

- Spintax mass generation and doorway page automation.
- Cloaking, hidden links, fake ratings, fake reviews, and fake live counters.
- Writing executable PHP pages or server config outside the marked rewrite block.
- Hosted CMS platforms without server access, such as Wix or Squarespace.

## Success

A team member can install the tool, finish the tour, create a page from an Array phrase or a Markdown file, and see that page live at a clean URL without copying files by hand. The maintainer can audit the whole generator by reading one PHP file and the template folder.
