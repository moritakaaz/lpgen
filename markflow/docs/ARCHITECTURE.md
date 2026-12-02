# ARCHITECTURE.md

Purpose. This file explains the stack, the layout, and the flow of lpgen.
Read when. You pick a stack or decide where code goes.
Do not read when. You need one feature detail. Open its spec instead.

## Detected stack

- Language. PHP 7.4 and 8.x on the server. Vanilla JavaScript in the browser.
- Framework. None. No Composer. No build step for the app itself.
- Database. None. State lives in browser local storage and in files on disk.
- Server. Apache or LiteSpeed for automatic rewrite merging. Nginx and IIS get generated snippets for manual merging.
- Tooling. PHP for build scripts. Node only for syntax checks during development.

## Layout

- `generator.php`. The whole app. UI, endpoints, page builders, AMP builders, scan, deploy.
- `sitemap-generator.php`. Standalone sitemap and robots builder.
- `templates/`. Editable HTML templates with tokens such as `{{brand}}`.
- `templates/amp/`. Editable AMP templates with the same tokens.
- `samples/`. CSV samples, dataset text files, array example, and Markdown examples.
- `build/`. Maintainer scripts and the installer readme source.
- `docs/`. English user documentation.
- `markflow/`. Project context, specs, and tasks.
- Runtime files next to `generator.php`. `config.php` holds the password hash and theme. Both are git-ignored.

`generator.php` embeds base64 copies of the templates, samples, the sitemap tool, and `build/installer-readme.txt`. The first-run installer writes them to disk when they are missing and never overwrites edited files. Keep the embedded copies in sync when you edit any embedded source file.

## Flow

1. The browser loads `generator.php` and signs in with the session login.
2. The workspace keeps page state in the browser and autosaves a draft to local storage.
3. Preview, audit, and deploy requests go to `generator.php` actions over JSON.
4. PHP builds pages from templates, runs the safety scan, and returns HTML or a deploy report.
5. Deploy writes pages into hidden storage and merges the marked rewrite block into the document root `.htaccess` with a dated backup.

## Decisions

- One PHP file holds the app so the maintainer can audit it end to end. Templates stay as separate editable files.
- The generator runs on the target server. There is no local export mode and no second codebase.
- Generated output is static HTML only. The generator never writes executable pages.
- Dangerous patterns from legacy tools are detected by the scan and blocked. They are not features.
