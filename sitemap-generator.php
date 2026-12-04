<?php
// Standalone sitemap, robots, and IndexNow generator. Shares the LP Generator password when config.php exists.
session_start();
function sm_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function sm_load_config() {
    $p = __DIR__ . '/config.php'; if (!is_file($p)) { return null; }
    if (function_exists('opcache_invalidate')) { @opcache_invalidate($p, true); }
    $c = include $p;
    return is_array($c) && !empty($c['hash']) ? $c : null;
}
$SM_CFG = sm_load_config();
$SM_LOCKED = $SM_CFG !== null && empty($_SESSION['lpgen_auth']);
if ($SM_LOCKED && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sm_pw'])) {
    if (password_verify((string)$_POST['sm_pw'], $SM_CFG['hash'])) { $_SESSION['lpgen_auth'] = true; $SM_LOCKED = false; }
}
function sm_is_url($v) { $u = parse_url(trim((string)$v)); return $u && isset($u['scheme']) && ($u['scheme'] === 'http' || $u['scheme'] === 'https') && !empty($u['host']); }
function sm_normalize_base($v) { return rtrim(trim((string)$v), '/'); }
function sm_skip_reason($url) {
    $path = (string)parse_url($url, PHP_URL_PATH);
    if (preg_match('#/bot(/|$)#', $path)) { return 'URL file bot tidak masuk sitemap'; }
    if (preg_match('#/amp(/|$)#', $path)) { return 'URL AMP tidak masuk sitemap, cukup URL canonical'; }
    return '';
}
function sm_build_entries($base, $lines, $lastmodDefault, &$errors, &$warnings, $scanLastmod = array()) {
    $entries = array(); $seen = array(); $base = sm_normalize_base($base);
    $baseHost = $base !== '' ? parse_url($base, PHP_URL_HOST) : '';
    if ($base !== '' && !sm_is_url($base)) { $errors[] = 'Domain dasar tidak valid: ' . $base; }
    foreach ($lines as $line) {
        $line = trim((string)$line); if ($line === '') { continue; }
        if (sm_is_url($line)) { $url = $line; }
        else {
            $path = '/' . ltrim($line, '/');
            if (strpos($path, '..') !== false) { $errors[] = 'Path ditolak: ' . $line; continue; }
            if ($base === '') { $errors[] = 'Domain dasar kosong untuk path: ' . $line; continue; }
            $url = $base . $path;
        }
        $skip = sm_skip_reason($url);
        if ($skip !== '') { $warnings[] = $skip . ': ' . $url; continue; }
        $host = parse_url($url, PHP_URL_HOST);
        if ($baseHost !== '' && $host !== $baseHost) { $warnings[] = 'Host berbeda dari domain dasar, dilewati: ' . $url; continue; }
        if (isset($seen[$url])) { continue; }
        $seen[$url] = true;
        $lm = isset($scanLastmod[$url]) ? $scanLastmod[$url] : $lastmodDefault;
        $entries[] = array('url' => $url, 'lastmod' => $lm);
    }
    return $entries;
}
function sm_xml($entries, $changefreq, $priority) {
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $x .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($entries as $en) {
        $x .= '  <url><loc>' . sm_e($en['url']) . '</loc>';
        if ($en['lastmod'] !== '') { $x .= '<lastmod>' . sm_e($en['lastmod']) . '</lastmod>'; }
        if ($changefreq !== '') { $x .= '<changefreq>' . sm_e($changefreq) . '</changefreq>'; }
        if ($priority !== '') { $x .= '<priority>' . sm_e($priority) . '</priority>'; }
        $x .= '</url>' . "\n";
    }
    $x .= '</urlset>' . "\n";
    return $x;
}
function sm_part_name($sitemapName, $i) { return preg_replace('/\.xml$/', '', $sitemapName) . '-' . $i . '.xml'; }
function sm_index_xml($base, $partNames, $lastmod) {
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $x .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($partNames as $n) {
        $x .= '  <sitemap><loc>' . sm_e($base . '/' . $n) . '</loc>';
        if ($lastmod !== '') { $x .= '<lastmod>' . sm_e($lastmod) . '</lastmod>'; }
        $x .= '</sitemap>' . "\n";
    }
    $x .= '</sitemapindex>' . "\n";
    return $x;
}
function sm_robots($base, $sitemapName) {
    $base = sm_normalize_base($base);
    $lines = array('User-agent: *', 'Allow: /', 'Disallow: /*/bot/', '');
    foreach (array('Googlebot', 'Bingbot', 'DuckDuckBot', 'YandexBot', 'Slurp', 'Applebot', 'MojeekBot', 'GPTBot', 'OAI-SearchBot', 'ClaudeBot', 'PerplexityBot') as $ua) {
        $lines[] = 'User-agent: ' . $ua; $lines[] = 'Allow: /'; $lines[] = 'Disallow: /*/bot/'; $lines[] = '';
    }
    $lines[] = 'Sitemap: ' . ($base !== '' ? $base . '/' . $sitemapName : '/' . $sitemapName);
    if ($base !== '' && $sitemapName !== 'sitemap.xml') { $lines[] = 'Sitemap: ' . $base . '/sitemap.xml'; }
    return implode("\n", $lines) . "\n";
}
function sm_scan_output() {
    $found = array(); $dir = __DIR__ . '/output';
    if (is_dir($dir)) {
        foreach (scandir($dir) as $it) {
            if ($it === '.' || $it === '..') { continue; }
            $f = $dir . '/' . $it . '/index.html';
            if (is_file($f)) { $found[$it] = date('Y-m-d', filemtime($f)); }
        }
    }
    ksort($found); return $found;
}
function sm_download($name, $type, $content) {
    header('Content-Type: ' . $type);
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('Content-Length: ' . strlen($content));
    echo $content; exit;
}
function sm_indexnow_key_valid($key) { return (bool)preg_match('/^[A-Za-z0-9-]{8,128}$/', (string)$key); }
function sm_indexnow_submit($entries, $base, $key, $sitemapName, $dryRun) {
    $host = parse_url(sm_normalize_base($base), PHP_URL_HOST);
    if (!$host) { return array(false, 'Domain dasar belum valid untuk IndexNow.'); }
    if (!sm_indexnow_key_valid($key)) { return array(false, 'Kunci IndexNow harus 8 sampai 128 huruf, angka, atau tanda hubung.'); }
    $urls = array();
    foreach ($entries as $en) { $urls[] = $en['url']; }
    $urls[] = sm_normalize_base($base) . '/' . $sitemapName;
    $payload = array('host' => $host, 'key' => $key, 'keyLocation' => sm_normalize_base($base) . '/' . $key . '.txt', 'urlList' => array_values(array_unique($urls)));
    if ($dryRun) { return array(true, 'Uji kering IndexNow: ' . count($payload['urlList']) . ' URL siap dikirim ke ' . $host . ' dengan file kunci ' . $payload['keyLocation'] . '.'); }
    $ctx = stream_context_create(array('http' => array('method' => 'POST', 'header' => "Content-Type: application/json; charset=utf-8\r\n", 'content' => json_encode($payload), 'timeout' => 12, 'ignore_errors' => true)));
    $res = @file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
    $status = 0;
    if (isset($http_response_header) && is_array($http_response_header)) {
        foreach ($http_response_header as $h) { if (preg_match('#^HTTP/\S+ (\d{3})#', $h, $m)) { $status = (int)$m[1]; break; } }
    }
    if ($res === false && $status === 0) { return array(false, 'IndexNow tidak bisa dihubungi dari server ini. Coba lagi nanti.'); }
    if (in_array($status, array(200, 202), true)) { return array(true, 'IndexNow terkirim ' . count($payload['urlList']) . ' URL ke Bing, Yandex, Naver, Seznam, dan Yep. Status ' . $status . '.'); }
    return array(false, 'IndexNow menjawab status ' . $status . '. Pastikan file kunci bisa dibuka di ' . $payload['keyLocation'] . ' lalu coba lagi.');
}
$message = ''; $errors = array(); $warnings = array(); $xmlPreview = ''; $entries = array(); $robotsPreview = '';
$baseIn = isset($_POST['base']) ? $_POST['base'] : 'https://brandkamu.id';
$pathsIn = isset($_POST['paths']) ? $_POST['paths'] : "/\n/beranda/\n/koleksi-unggulan/\n/panduan-pemula/";
$freqIn = isset($_POST['changefreq']) ? $_POST['changefreq'] : 'weekly';
$prioIn = isset($_POST['priority']) ? $_POST['priority'] : '0.8';
$lmMode = isset($_POST['lm_mode']) ? $_POST['lm_mode'] : 'today';
$lmCustom = isset($_POST['lm_custom']) ? $_POST['lm_custom'] : '';
$sitemapName = isset($_POST['sitemap_name']) && $_POST['sitemap_name'] === 'sitemap-lp.xml' ? 'sitemap-lp.xml' : 'sitemap.xml';
$keyIn = isset($_POST['indexnow_key']) ? preg_replace('/[^A-Za-z0-9-]/', '', trim((string)$_POST['indexnow_key'])) : '';
if (!$SM_LOCKED && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['do']) ? $_POST['do'] : '';
    if ($action === 'gen_key') { $keyIn = bin2hex(random_bytes(16)); $message = 'Kunci IndexNow dibuat. Simpan ke output atau unduh file kuncinya, lalu unggah ke root domain.'; }
    $lastmod = $lmMode === 'custom' ? trim($lmCustom) : ($lmMode === 'none' ? '' : date('Y-m-d'));
    if ($lastmod !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod)) { $errors[] = 'Tanggal lastmod harus format YYYY-MM-DD.'; $lastmod = ''; }
    if (!in_array($freqIn, array('', 'always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'), true)) { $freqIn = 'weekly'; }
    if (!preg_match('/^(0(\.\d)?|1(\.0)?)$/', (string)$prioIn)) { $errors[] = 'Priority harus antara 0.0 sampai 1.0.'; $prioIn = '0.8'; }
    if ($action === 'scan') {
        $found = sm_scan_output(); $lines = array(); $scanLm = array();
        foreach ($found as $slug => $lm) { $lines[] = '/' . $slug . '/'; $scanLm[sm_normalize_base($baseIn) . '/' . $slug . '/'] = $lm; }
        if (!$found) { $errors[] = 'Tidak ada index.html yang ditemukan di folder output.'; }
        $entries = sm_build_entries($baseIn, $lines, $lastmod, $errors, $warnings, $lmMode === 'none' ? array() : $scanLm);
    } else {
        $entries = sm_build_entries($baseIn, explode("\n", (string)$pathsIn), $lastmod, $errors, $warnings);
    }
    $chunks = array_chunk($entries, 50000);
    $split = count($chunks) > 1;
    if ($split) {
        $partNames = array();
        foreach ($chunks as $i => $c) { $partNames[] = sm_part_name($sitemapName, $i + 1); }
        $xmlPreview = sm_index_xml(sm_normalize_base($baseIn), $partNames, $lastmod);
        $warnings[] = 'URL melebihi 50.000, sitemap dipecah menjadi ' . count($chunks) . ' file dengan indeks ' . $sitemapName . '.';
    } else {
        $xmlPreview = sm_xml($entries, $freqIn, $prioIn);
    }
    $robotsPreview = sm_robots($baseIn, $sitemapName);
    if ($action === 'dl_sitemap' && !$errors) { sm_download($sitemapName, 'application/xml', $xmlPreview); }
    if ($action === 'dl_robots' && !$errors) { sm_download('robots.txt', 'text/plain', $robotsPreview); }
    if ($action === 'dl_key') {
        if (!sm_indexnow_key_valid($keyIn)) { $errors[] = 'Kunci IndexNow belum valid untuk diunduh.'; }
        else { sm_download($keyIn . '.txt', 'text/plain', $keyIn); }
    }
    if ($action === 'indexnow' && !$errors) {
        list($ok, $msg) = sm_indexnow_submit($entries, $baseIn, $keyIn, $sitemapName, !empty($_POST['dry']));
        if ($ok) { $message = $msg; } else { $errors[] = $msg; }
    }
    if ($action === 'save' && !$errors) {
        $out = __DIR__ . '/output';
        if (!is_dir($out)) { mkdir($out, 0775, true); }
        if ($split) {
            foreach ($chunks as $i => $c) { file_put_contents($out . '/' . sm_part_name($sitemapName, $i + 1), sm_xml($c, $freqIn, $prioIn)); }
        }
        file_put_contents($out . '/' . $sitemapName, $xmlPreview);
        file_put_contents($out . '/robots.txt', $robotsPreview);
        $extra = '';
        if (sm_indexnow_key_valid($keyIn)) { file_put_contents($out . '/' . $keyIn . '.txt', $keyIn); $extra = ' File kunci IndexNow ikut disimpan.'; }
        $message = $sitemapName . ' dan robots.txt disimpan ke folder output. Total URL: ' . count($entries) . '.' . $extra;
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
<style>body{font-family:Arial,sans-serif;background:#f4f4f5;margin:0;color:#18181b}.wrap{max-width:820px;margin:0 auto;padding:24px 16px 48px}.card{background:#fff;border:1px solid #e4e4e7;border-radius:10px;padding:20px}label{display:block;font-weight:700;margin:12px 0 4px}input,textarea,select{width:100%;border:1px solid #d4d4d8;border-radius:8px;padding:8px 10px;font:inherit;box-sizing:border-box}textarea{min-height:150px}.row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}.btn{display:inline-flex;align-items:center;gap:6px;background:#15803d;color:#fff;border:1px solid #15803d;border-radius:8px;padding:9px 14px;font-weight:700;cursor:pointer}.ic{width:16px;height:16px;flex:0 0 auto}h1{display:flex;align-items:center;gap:8px}h1 .ic{width:22px;height:22px;color:#15803d}.btn.ghost{background:#fff;color:#18181b;border-color:#d4d4d8}.err{background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:10px 12px;margin:10px 0}.warn{background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:10px 12px;margin:10px 0}.ok{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;margin:10px 0}pre{background:#fafafa;border:1px solid #e4e4e7;border-radius:8px;padding:12px;overflow:auto;font-size:12px}.hint{color:#71717a;font-size:13px}</style>
</head>
<body>
<div class="wrap">
<p><a href="generator.php">&larr; Kembali ke LP Generator</a></p>
<div class="card">
<h1 style="margin-top:0"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><rect width="6" height="6" x="16" y="16" rx="1"/><rect width="6" height="6" x="2" y="16" rx="1"/><rect width="6" height="6" x="9" y="2" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3m-7-4V8"/></g></svg>Sitemap Generator</h1>
<?php if ($SM_LOCKED) { ?>
<p>Alat ini memakai kata sandi LP Generator yang sama. Masuk dulu untuk melanjutkan.</p>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sm_pw'])) { echo '<div class="err">Kata sandi salah.</div>'; } ?>
<form method="post">
<label for="sm_pw">Kata sandi</label>
<input id="sm_pw" name="sm_pw" type="password" autocomplete="current-password">
<div style="margin-top:14px"><button class="btn" type="submit">Masuk</button></div>
</form>
<?php } else { ?>
<p>Buat sitemap dan robots.txt dari daftar path atau URL lengkap, atau pindai folder output untuk menemukan halaman yang sudah disimpan. URL file bot dan AMP dilewati otomatis, lastmod hasil pindai mengikuti tanggal ubah file, dan IndexNow memberi tahu Bing, Yandex, Naver, Seznam, dan Yep.</p>
<?php if ($SM_CFG === null) { echo '<div class="warn">Belum ada kata sandi LP Generator di folder ini, jadi alat ini terbuka tanpa login. Buat kata sandi di LP Generator agar alat ini ikut terkunci.</div>'; } ?>
<?php if ($message !== '') { echo '<div class="ok">' . sm_e($message) . '</div>'; } ?>
<?php if ($errors) { echo '<div class="err"><strong>' . count($errors) . ' kesalahan</strong><ul>'; foreach ($errors as $e) { echo '<li>' . sm_e($e) . '</li>'; } echo '</ul></div>'; } ?>
<?php if ($warnings) { echo '<div class="warn"><strong>' . count($warnings) . ' peringatan</strong><ul>'; foreach ($warnings as $w) { echo '<li>' . sm_e($w) . '</li>'; } echo '</ul></div>'; } ?>
<form method="post">
<label for="base">Domain dasar</label>
<input id="base" name="base" value="<?php echo sm_e($baseIn); ?>" placeholder="https://brandkamu.id">
<label for="paths">Daftar path atau URL lengkap, satu per baris</label>
<textarea id="paths" name="paths"><?php echo sm_e($pathsIn); ?></textarea>
<div class="row">
<div><label for="sitemap_name">Nama file sitemap</label><select id="sitemap_name" name="sitemap_name"><option value="sitemap.xml"<?php echo $sitemapName === 'sitemap.xml' ? ' selected' : ''; ?>>sitemap.xml</option><option value="sitemap-lp.xml"<?php echo $sitemapName === 'sitemap-lp.xml' ? ' selected' : ''; ?>>sitemap-lp.xml</option></select></div>
<div><label for="lm_mode">Lastmod</label><select id="lm_mode" name="lm_mode"><option value="today"<?php echo $lmMode === 'today' ? ' selected' : ''; ?>>Hari ini</option><option value="custom"<?php echo $lmMode === 'custom' ? ' selected' : ''; ?>>Tanggal khusus</option><option value="none"<?php echo $lmMode === 'none' ? ' selected' : ''; ?>>Tanpa lastmod</option></select></div>
<div><label for="lm_custom">Tanggal khusus</label><input id="lm_custom" name="lm_custom" type="date" value="<?php echo sm_e($lmCustom); ?>"></div>
</div>
<div class="row">
<div><label for="changefreq">Changefreq</label><select id="changefreq" name="changefreq"><?php foreach (array('daily','weekly','monthly','yearly','never') as $f) { echo '<option value="' . $f . '"' . ($freqIn === $f ? ' selected' : '') . '>' . $f . '</option>'; } ?></select></div>
<div><label for="priority">Priority, 0.0 sampai 1.0</label><input id="priority" name="priority" value="<?php echo sm_e($prioIn); ?>"></div>
<div><label for="indexnow_key">Kunci IndexNow</label><input id="indexnow_key" name="indexnow_key" value="<?php echo sm_e($keyIn); ?>" placeholder="8 sampai 128 huruf, angka, atau tanda hubung" autocomplete="off"></div>
</div>
<p class="hint">Changefreq dan priority diabaikan Google, lastmod yang akurat lebih berguna. File kunci IndexNow harus bisa dibuka di root domain sebelum pengiriman pertama.</p>
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
<button class="btn" type="submit" name="do" value="preview">Pratinjau dan Hitung</button>
<button class="btn" type="submit" name="do" value="dl_sitemap">Unduh sitemap</button>
<button class="btn ghost" type="submit" name="do" value="dl_robots">Unduh robots.txt</button>
<button class="btn ghost" type="submit" name="do" value="save">Simpan ke output</button>
<button class="btn ghost" type="submit" name="do" value="scan">Pindai folder output</button>
<button class="btn ghost" type="submit" name="do" value="gen_key">Buat kunci IndexNow</button>
<button class="btn ghost" type="submit" name="do" value="dl_key">Unduh file kunci</button>
<button class="btn" type="submit" name="do" value="indexnow">Kirim ke IndexNow</button>
</div>
</form>
<?php if ($xmlPreview !== '') { echo '<h2>Hasil ' . sm_e($sitemapName) . ', ' . count($entries) . ' URL</h2><pre>' . sm_e($xmlPreview) . '</pre>'; } ?>
<?php if ($robotsPreview !== '') { echo '<h2>Hasil robots.txt</h2><pre>' . sm_e($robotsPreview) . '</pre>'; } ?>
<?php } ?>
<p class="hint">PHP <?php echo sm_e(PHP_VERSION); ?> - File ini tidak membutuhkan database.</p>
</div>
</div>
</body>
</html>
