# LP Generator

[![Tests](https://github.com/moritakaaz/lpgen/actions/workflows/tests.yml/badge.svg)](https://github.com/moritakaaz/lpgen/actions/workflows/tests.yml)
[![Latest release](https://img.shields.io/github/v/release/moritakaaz/lpgen)](https://github.com/moritakaaz/lpgen/releases/latest)
[![Built with Markflow](https://img.shields.io/badge/Built%20with-Markflow-2ea44f)](https://github.com/moritakaaz/markflow)

LP Generator is a PHP web app for building landing pages on your own website. You work in a live browser workspace, preview the HTML and AMP versions side by side, and valid pages publish themselves at clean URLs such as `domain.com/your-slug/`.

This repository is built and maintained with [Markflow](https://github.com/moritakaaz/markflow), a structured approach to building software through living documentation. The specs, decisions, and agent workflows live in the `markflow/` folder.

The app ships as one uploadable `lpgen` folder. The workspace lives in `generator.php`, templates and sample data sit next to it, and a companion `sitemap-generator.php` builds sitemaps for existing sites.

## What it does

- Five templates (Emas Klasik, Merah Premium, Marun Live, Biru, Ungu), each with a matching AMP version and a welcome popup
- One workspace for many pages, with complete dummy data in every template so you only replace brand, keywords, and button URLs
- Moneysite routing with one destination domain for all buttons and a searchable outbound choice list
- Twelve image slots with a square 1:1 banner default and automatic WebP compression
- Per-page SEO with target keyword, density meter, canonical editor, and internal links
- A bot prerender file per page for crawlers and AI bots, guarded by parity checks. Strict mode keeps bot text identical to the human page. Flexible mode allows different wording while facts, numbers, and links stay the same. Generate blocks when bot content drifts from the human page
- Search engine registration in one place. Verification meta tags and verification files (the HTML file method from Google Search Console, `BingSiteAuth.xml`, and the Yandex, Naver, Baidu, and Pinterest files) are written to the domain root on generate. IndexNow notifies Bing, Yandex, Naver, Seznam, and Yep on every generate. The generated sitemap and robots rules cover every crawler, including DuckDuckBot
- Bulk input through Markdown files for AI agents, CSV imports, datasets, sitemap import, and the keyword Array tab
- Brand References in the Array tab. Paste a long list of brand names, pick search intents such as login and daftar, and generate one keyword-targeted page per brand and intent in batches, with an automatic Daftar Brand hub page linking them all
- A safety scan that blocks spintax, cloaking, hidden links, and fake rating schema before anything publishes
- A User-Agent test panel that checks what desktop, mobile, search bots, AI bots, and social preview bots receive from your live pages
- An interactive tour and practice checklist built into the app
- Auto-generate into hidden storage with CMS presets for WordPress, Joomla, Drupal, Laravel, Magento, and other PHP CMS layouts
- Backup exports when you need files elsewhere, including ZIP download, output folder, and single-page HTML download or copy

## Download

Grab the ready-to-upload package from the [latest release](https://github.com/moritakaaz/lpgen/releases/latest). Unzip it and upload the `lpgen` folder to your website.

## Requirements

- A PHP web server such as Apache, Nginx, or IIS
- The GD extension for WebP image conversion (optional)
- The ZipArchive extension for ZIP export (optional, a built-in writer covers servers without it)

## Quick start

1. Upload the `lpgen` folder one level below your document root, for example `public_html/lpgen`.
2. Open `https://yourdomain/lpgen/generator.php` and create a strong password.
3. Follow the interactive tour, set your base domain, and pick your CMS preset on the Generate tab.
4. Add pages by hand, from a Markdown file, or from the Array tab. Valid changes publish automatically.
5. On the Generate tab, open the search engine group. Create an IndexNow key, add your verification codes or files, and generate once so everything lands on the domain.
6. Submit `https://yourdomain/sitemap-lp.xml` in Google Search Console and Bing Webmaster Tools.

Generated files live in a hidden storage folder, while public URLs stay at `domain.com/your-slug/` through internal rewrites. The sitemap, robots rules, verification files, and the IndexNow key file are written to the document root so search engines find them at the expected addresses.

## Updating

Download the new release, overwrite `generator.php` and the `templates` folder in your existing `lpgen` folder, and keep your `config.php`. Then hard refresh the workspace with Ctrl+F5. Your password, theme, and drafts stay untouched.

## Repository layout

- `generator.php` holds the workspace, the API, and the page builders
- `sitemap-generator.php` builds a sitemap, robots rules, and IndexNow submissions for an existing site, behind the same password as the workspace
- `templates/` holds the five page templates, their AMP versions, and the bot template
- `samples/` holds Markdown, CSV, and text samples for bulk input
- `build/` builds the release package into `dist/lpgen.zip`
- `docs/` holds deployment notes
- `markflow/` holds project context and specs

## Docs

- [Server deployment](docs/DEPLOYMENT.md)
- Project context and specs live in [markflow/](markflow/README.md)

## License

MIT
