<?php
// Refresh embedded copies and build dist/lpgen.zip.
// Usage: php build/build.php

$root = dirname(__DIR__);
$embedded = [
    "tpl_emas" => "templates/template-a-emas.html",
    "tpl_merah" => "templates/template-b-merah.html",
    "tpl_marun" => "templates/template-c-marun.html",
    "tpl_biru" => "templates/template-d-biru.html",
    "tpl_ungu" => "templates/template-e-ungu.html",
    "tpl_bot" => "templates/template-bot.html",
    "amp_emas" => "templates/amp/template-a-emas.amp.html",
    "amp_merah" => "templates/amp/template-b-merah.amp.html",
    "amp_marun" => "templates/amp/template-c-marun.amp.html",
    "amp_biru" => "templates/amp/template-d-biru.amp.html",
    "amp_ungu" => "templates/amp/template-e-ungu.amp.html",
    "sample_pages" => "samples/pages.csv",
    "sample_faq" => "samples/faq.csv",
    "sample_reviews" => "samples/reviews.csv",
    "sample_info" => "samples/info.csv",
    "sample_schedule" => "samples/schedule.csv",
    "sample_array" => "samples/array.txt",
    "sample_brand" => "samples/brand.txt",
    "sample_title" => "samples/title.txt",
    "sample_meta" => "samples/meta.txt",
    "sample_description" => "samples/description.txt",
    "sample_gambar" => "samples/gambar.txt",
    "sample_md_contoh" => "samples/contoh-lp.md",
    "sample_md_template" => "samples/template-lp.md",
    "sample_md_game" => "samples/contoh-game.md",
    "sample_md_katalog" => "samples/kerangka-katalog.md",
    "sample_md_katalogisi" => "samples/contoh-katalog-terisi.md",
    "sitemap_tool" => "sitemap-generator.php",
    "readme" => "build/installer-readme.txt",
];

$genPath = $root . "/generator.php";
$gen = file_get_contents($genPath);
foreach ($embedded as $key => $rel) {
    $file = $root . "/" . $rel;
    if (!is_file($file)) {
        fwrite(STDERR, "Missing file: $rel\n");
        exit(1);
    }
    $b64 = base64_encode(file_get_contents($file));
    $gen = preg_replace_callback(
        "/('" . $key . "'\\s*=>\\s*')[A-Za-z0-9+\\/=]*(')/",
        function ($m) use ($b64) { return $m[1] . $b64 . $m[2]; },
        $gen,
        1
    );
}
file_put_contents($genPath, $gen);
echo "Refreshed " . count($embedded) . " embedded copies\n";

foreach (["generator.php", "sitemap-generator.php"] as $phpFile) {
    exec("php -l " . escapeshellarg($root . "/" . $phpFile), $out, $code);
    echo implode("\n", $out) . "\n";
    if ($code !== 0) exit(1);
    $out = [];
}

if (!class_exists("ZipArchive")) {
    fwrite(STDERR, "ZipArchive is required to build the package.\n");
    exit(1);
}

$skipDirs = ["dist", "build", "docs", "markflow", ".git", "output", ".agents"];
$skipFiles = ["config.php", "AGENTS.md", "README.md", "LICENSE", ".gitignore"];
$files = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $info) {
    if (!$info->isFile()) continue;
    $rel = str_replace("\\", "/", substr($info->getPathname(), strlen($root) + 1));
    $parts = explode("/", $rel);
    if (array_intersect($parts, $skipDirs)) continue;
    if (in_array(basename($rel), $skipFiles, true)) continue;
    $files[] = $rel;
}
sort($files);

$dist = $root . "/dist";
if (!is_dir($dist)) mkdir($dist, 0777, true);
$path = $dist . "/lpgen.zip";
$zip = new ZipArchive();
$zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
foreach ($files as $rel) {
    $zip->addFile($root . "/" . $rel, "lpgen/" . $rel);
}
$zip->addFile($root . "/docs/DEPLOYMENT.md", "lpgen/README-server.txt");
$zip->close();
echo $path . " " . filesize($path) . " bytes\n";
