# LP Generator

A single-file PHP landing page generator that runs on your website. Build landing pages in a live workspace, preview HTML and AMP side by side, and pages publish themselves at clean URLs such as `domain.com/your-slug/`.

## Features

- Five templates with matching AMP versions and a welcome popup
- Moneysite routing: one destination domain for all buttons and a searchable outbound choice list
- Square-first image slots (1:1) with automatic compression
- Per-page SEO: target keyword, density meter, canonical editor, internal links
- Search engine registration: verification tags and verification files (the HTML file method from Google Search Console, BingSiteAuth.xml, Yandex, Naver, Baidu, and Pinterest files) written to the domain root on generate, IndexNow submission to Bing, Yandex, Naver, Seznam, and Yep, plus sitemap and robots rules for every crawler including DuckDuckBot
- Bulk input: Markdown import for AI agents, CSV, datasets, sitemap import, keyword Array
- Safety scan that blocks spintax, cloaking, hidden links, and fake rating schema
- Interactive tour and practice checklist built into the app
- Auto-generate into hidden storage, with CMS presets for WordPress, Joomla, Drupal, Laravel, Magento, and other PHP CMS
- Backup export when you need files elsewhere: ZIP download, output folder, single-page HTML download and copy

## Download

Grab the ready-to-upload package from the [latest release](https://github.com/moritakaaz/lpgen/releases/latest). Unzip it and upload the `lpgen` folder to your website.

## Quick start

1. Upload the `lpgen` folder one level below your document root, for example `public_html/lpgen`.
2. Open `https://yourdomain/lpgen/generator.php` and create a strong password.
3. Follow the interactive tour, set your base domain, and pick your CMS preset on the Generate tab.
4. Add pages by hand, from a Markdown file, or from the Array tab. Valid changes publish automatically.

Generated files live in a hidden storage folder, while public URLs stay at `domain.com/your-slug/` through internal rewrites. Register `https://yourdomain/sitemap-lp.xml` in Google Search Console.

## Docs

- [Server deployment](docs/DEPLOYMENT.md)
- Project context and specs live in [markflow/](markflow/README.md)

## License

MIT
