# Server deployment

LP Generator installs on the target website itself. There is no export step. Every valid change is auto-generated into a hidden storage folder on the server, and visitors reach the pages at clean URLs such as `domain.com/your-slug/` and `domain.com/your-slug/amp/`.

## How it works

1. Pages are written to the storage folder, for example `wp-content/uploads/lpgen-pages/your-slug/index.html`.
2. A rewrite block is merged into the document root `.htaccess`, above the CMS or framework block, between `# BEGIN LP Generator mobile AMP` and `# END LP Generator mobile AMP` markers.
3. Internal rewrites serve `domain.com/your-slug/` from the storage folder without changing the public URL. Mobile visitors are first redirected with a 302 to `/your-slug/amp/`, which is then served the same way. `assets/` and `sitemap-lp.xml` are rewritten too.
4. Before the `.htaccess` is changed, the previous file is backed up as `.htaccess.lpgen-bak-YYYYMMDD-HHMMSS`. A `Sitemap:` line is appended to `robots.txt` when missing, also with a dated backup.
5. Existing application files such as `index.php` are never overwritten, and routes outside the LP slug list keep going to the CMS or framework.

## CMS presets

Pick the preset on the Generate tab. It sets the hidden storage folder and shows placement guidance.

| CMS | Generator folder | Storage folder |
| --- | --- | --- |
| WordPress | `public_html/lpgen` | `wp-content/uploads/lpgen-pages` |
| Joomla | document root `/lpgen` | `media/lpgen-pages` |
| Drupal | `web/lpgen` on Composer installs | `sites/default/files/lpgen-pages` |
| Laravel / CodeIgniter | `public/lpgen` | `public/lpgen-pages` |
| Magento 2 | `pub/lpgen` | `pub/media/lpgen-pages` |
| OpenCart | document root `/lpgen` | `image/catalog/lpgen-pages` |
| PrestaShop | document root `/lpgen` | `img/lpgen-pages` |
| Plain PHP / static | document root `/lpgen` | `lpgen-pages` |

The generator folder can be renamed to something hard to guess, as long as it stays one level below the document root. Do not move the generator into an uploads folder: many hosts disable PHP execution there. Only the generated files belong in hidden storage.

A **random folder** button creates a storage folder such as `wp-content/uploads/lp-x7k2m9qa`. The rewrite block is updated on the next generate.

## Server support

- **Apache and LiteSpeed** with `mod_rewrite` enabled: the rewrite block is merged automatically.
- **Nginx**: Nginx does not read `.htaccess`. Each generate writes `nginx-lpgen.txt` into the storage folder. An admin includes its `map` in the `http` block and its `location` rules in the site `server` block, before the CMS `location /`, then reloads Nginx.
- **IIS**: each generate writes `webconfig-lpgen.txt`. An admin merges those URL Rewrite rules into the document root `web.config`, before the CMS rules.
- **Non-PHP CMS** such as Ghost can be served when the same server also runs PHP-FPM for the generator and Nginx uses the snippet above.
- **Hosted CMS without server access** such as Wix or Squarespace cannot run LP Generator, because there is no document root to write to.

The Generate tab detects the server software and tells you which path applies.

## Files written on each generate

- `<slug>/index.html` for every page, plus `<slug>/amp/index.html` when AMP is on
- `assets/` for uploaded images
- `sitemap-lp.xml`
- `nginx-lpgen.txt` and `webconfig-lpgen.txt` snippets
- The marked rewrite block in the document root `.htaccess` (Apache and LiteSpeed)
- A `Sitemap:` line in `robots.txt` when missing

Folders of deleted pages are intentionally not removed automatically. Delete them manually from the storage folder when a page is retired.

## Safety rules

- Storage must resolve inside the document root; paths outside it and the generator's own `templates/` or `samples/` folders are rejected.
- Only `.html`, `.xml`, `.txt`, and image extensions are written. Slugs are sanitized and path traversal is blocked.
- Auto-generate runs only when validation passes and the pre-export scan finds no high-severity patterns.
- LP slugs must not collide with existing CMS pages or routes.
- PrestaShop can regenerate `.htaccess` when its SEO settings are saved. Run **Generate Sekarang** again afterwards to restore the LP block.
