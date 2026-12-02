<?php
// Standalone sitemap and robots generator for XAMPP, no database needed
function sm_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function sm_is_url($v) { $u = parse_url(trim((string)$v)); return $u && isset($u['scheme']) && ($u['scheme'] === 'http' || $u['scheme'] === 'https') && !empty($u['host']); }
function sm_normalize_base($v) { return rtrim(trim((string)$v), '/'); }
function sm_build_entries($base, $lines, &$errors) {
    $entries = array(); $base = sm_normalize_base($base);
    if ($base !== '' && !sm_is_url($base)) { $errors[] = 'Domain dasar tidak valid: ' . $base; }
    foreach ($lines as $line) {
        $line = trim((string)$line); if ($line === '') { continue; }
        if (sm_is_url($line)) { $entries[] = $line; continue; }
        $path = '/' . ltrim($line, '/');
        if (strpos($path, '..') !== false) { $errors[] = 'Path ditolak: ' . $line; continue; }
        if ($base === '') { $errors[] = 'Domain dasar kosong untuk path: ' . $line; continue; }
        $entries[] = $base . $path;
    }
    return array_values(array_unique($entries));
}
function sm_xml($entries, $lastmod, $changefreq, $priority) {
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $x .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($entries as $url) {
        $x .= '  <url><loc>' . sm_e($url) . '</loc>';
        if ($lastmod !== '') { $x .= '<lastmod>' . sm_e($lastmod) . '</lastmod>'; }
        if ($changefreq !== '') { $x .= '<changefreq>' . sm_e($changefreq) . '</changefreq>'; }
        if ($priority !== '') { $x .= '<priority>' . sm_e($priority) . '</priority>'; }
        $x .= '</url>' . "\n";
    }
    $x .= '</urlset>' . "\n";
    return $x;
}
function sm_robots($base) { $base = sm_normalize_base($base); return "User-agent: *\nAllow: /\nSitemap: " . ($base !== '' ? $base . '/sitemap.xml' : '/sitemap.xml') . "\n"; }
function sm_scan_output() {
    $slugs = array(); $dir = __DIR__ . '/output';
    if (is_dir($dir)) {
        $items = scandir($dir);
        foreach ($items as $it) {
            if ($it === '.' || $it === '..') { continue; }
            if (is_file($dir . '/' . $it . '/index.html')) { $slugs[] = $it; }
        }
    }
    sort($slugs); return $slugs;
}
function sm_download($name, $type, $content) {
    header('Content-Type: ' . $type);
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('Content-Length: ' . strlen($content));
    echo $content; exit;
}
$message = ''; $errors = array(); $xmlPreview = ''; $entries = array();
$baseIn = isset($_POST['base']) ? $_POST['base'] : 'https://brandkamu.id';
$pathsIn = isset($_POST['paths']) ? $_POST['paths'] : "/\n/beranda/\n/koleksi-unggulan/\n/panduan-pemula/";
$freqIn = isset($_POST['changefreq']) ? $_POST['changefreq'] : 'weekly';
$prioIn = isset($_POST['priority']) ? $_POST['priority'] : '0.8';
$lmMode = isset($_POST['lm_mode']) ? $_POST['lm_mode'] : 'today';
$lmCustom = isset($_POST['lm_custom']) ? $_POST['lm_custom'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['do']) ? $_POST['do'] : '';
    $lastmod = $lmMode === 'custom' ? trim($lmCustom) : ($lmMode === 'none' ? '' : date('Y-m-d'));
    if ($lastmod !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod)) { $errors[] = 'Tanggal lastmod harus format YYYY-MM-DD.'; $lastmod = ''; }
    if (!in_array($freqIn, array('', 'always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'), true)) { $freqIn = 'weekly'; }
    if (!preg_match('/^(0(\.\d)?|1(\.0)?)$/', (string)$prioIn)) { $errors[] = 'Priority harus antara 0.0 sampai 1.0.'; $prioIn = '0.8'; }
    if ($action === 'scan') {
        $slugs = sm_scan_output(); $lines = array();
        foreach ($slugs as $s) { $lines[] = '/' . $s . '/'; }
        if (!$slugs) { $errors[] = 'Tidak ada index.html yang ditemukan di folder output.'; }
        $entries = sm_build_entries($baseIn, $lines, $errors);
    } else {
        $entries = sm_build_entries($baseIn, explode("\n", (string)$pathsIn), $errors);
    }
    $xmlPreview = sm_xml($entries, $lastmod, $freqIn, $prioIn);
    if ($action === 'dl_sitemap' && !$errors) { sm_download('sitemap.xml', 'application/xml', $xmlPreview); }
    if ($action === 'dl_robots' && !$errors) { sm_download('robots.txt', 'text/plain', sm_robots($baseIn)); }
    if ($action === 'save' && !$errors) {
        $out = __DIR__ . '/output';
        if (!is_dir($out)) { mkdir($out, 0775, true); }
        file_put_contents($out . '/sitemap.xml', $xmlPreview);
        file_put_contents($out . '/robots.txt', sm_robots($baseIn));
        $message = 'sitemap.xml dan robots.txt disimpan ke folder output. Total URL: ' . count($entries);
    }
    if ($action === 'preview' || $action === 'scan') { $message = 'Total URL valid: ' . count($entries); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sitemap Generator</title>
<style>body{font-family:Arial,sans-serif;background:#f4f4f5;margin:0;color:#18181b}.wrap{max-width:820px;margin:0 auto;padding:24px 16px 48px}.card{background:#fff;border:1px solid #e4e4e7;border-radius:10px;padding:20px}label{display:block;font-weight:700;margin:12px 0 4px}input,textarea,select{width:100%;border:1px solid #d4d4d8;border-radius:8px;padding:8px 10px;font:inherit}textarea{min-height:150px}.row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}.btn{display:inline-flex;align-items:center;gap:6px;background:#15803d;color:#fff;border:1px solid #15803d;border-radius:8px;padding:9px 14px;font-weight:700;cursor:pointer}.ic{width:16px;height:16px;flex:0 0 auto}h1{display:flex;align-items:center;gap:8px}h1 .ic{width:22px;height:22px;color:#15803d}.btn.ghost{background:#fff;color:#18181b;border-color:#d4d4d8}.err{background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:10px 12px;margin:10px 0}.ok{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;margin:10px 0}pre{background:#fafafa;border:1px solid #e4e4e7;border-radius:8px;padding:12px;overflow:auto;font-size:12px}</style>
</head>
<body>
<div class="wrap">
<p><a href="generator.php">&larr; Kembali ke LP Generator</a></p>
<div class="card">
<h1 style="margin-top:0"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><rect width="6" height="6" x="16" y="16" rx="1"/><rect width="6" height="6" x="2" y="16" rx="1"/><rect width="6" height="6" x="9" y="2" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3m-7-4V8"/></g></svg>Sitemap Generator</h1>
<p>Buat sitemap.xml dan robots.txt dari daftar path atau URL lengkap, atau pindai folder output untuk menemukan halaman yang sudah disimpan.</p>
<?php if ($message !== '') { echo '<div class="ok">' . sm_e($message) . '</div>'; } ?>
<?php if ($errors) { echo '<div class="err"><strong>' . count($errors) . ' kesalahan</strong><ul>'; foreach ($errors as $e) { echo '<li>' . sm_e($e) . '</li>'; } echo '</ul></div>'; } ?>
<form method="post">
<label for="base">Domain dasar</label>
<input id="base" name="base" value="<?php echo sm_e($baseIn); ?>" placeholder="https://brandkamu.id">
<label for="paths">Daftar path atau URL lengkap, satu per baris</label>
<textarea id="paths" name="paths"><?php echo sm_e($pathsIn); ?></textarea>
<div class="row">
<div><label for="lm_mode">Lastmod</label><select id="lm_mode" name="lm_mode"><option value="today"<?php echo $lmMode === 'today' ? ' selected' : ''; ?>>Hari ini</option><option value="custom"<?php echo $lmMode === 'custom' ? ' selected' : ''; ?>>Tanggal khusus</option><option value="none"<?php echo $lmMode === 'none' ? ' selected' : ''; ?>>Tanpa lastmod</option></select></div>
<div><label for="lm_custom">Tanggal khusus</label><input id="lm_custom" name="lm_custom" type="date" value="<?php echo sm_e($lmCustom); ?>"></div>
<div><label for="changefreq">Changefreq</label><select id="changefreq" name="changefreq"><?php foreach (array('daily','weekly','monthly','yearly','never') as $f) { echo '<option value="' . $f . '"' . ($freqIn === $f ? ' selected' : '') . '>' . $f . '</option>'; } ?></select></div>
</div>
<label for="priority">Priority, 0.0 sampai 1.0</label>
<input id="priority" name="priority" value="<?php echo sm_e($prioIn); ?>">
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
<button class="btn" type="submit" name="do" value="preview"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2m10 0h2a2 2 0 0 1 2 2v2m0 10v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/><path d="m16 16l-1.9-1.9"/></g></svg>Pratinjau dan Hitung</button>
<button class="btn" type="submit" name="do" value="dl_sitemap"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 15V3m9 12v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10l5 5l5-5"/></g></svg>Unduh sitemap.xml</button>
<button class="btn ghost" type="submit" name="do" value="dl_robots"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 15V3m9 12v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10l5 5l5-5"/></g></svg>Unduh robots.txt</button>
<button class="btn ghost" type="submit" name="do" value="save"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7M7 3v4a1 1 0 0 0 1 1h7"/></g></svg>Simpan ke output</button>
<button class="btn ghost" type="submit" name="do" value="scan"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 14l1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2"/></svg>Pindai folder output</button>
</div>
</form>
<?php if ($xmlPreview !== '') { echo '<h2>Hasil sitemap.xml, ' . count($entries) . ' URL</h2><pre>' . sm_e($xmlPreview) . '</pre>'; } ?>
<p style="color:#71717a;font-size:13px">PHP <?php echo sm_e(PHP_VERSION); ?> - File ini berdiri sendiri dan tidak membutuhkan database.</p>
</div>
</div>
</body>
</html>
