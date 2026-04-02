<?php
// copy_full.php
// Menyalin semua file .php dari root ke folder 1..10 sebagai salinan penuh
$root = __DIR__ . DIRECTORY_SEPARATOR;
$folders = range(1, 10);
$skip = ['index.html', 'style.css'];
$files = array_filter(scandir($root), function ($f) use ($root, $skip) {
    if ($f === '.' || $f === '..') return false;
    if (in_array($f, $skip)) return false;
    $path = $root . $f;
    return is_file($path) && (pathinfo($f, PATHINFO_EXTENSION) === 'php');
});

foreach ($folders as $d) {
    $dir = $root . $d . DIRECTORY_SEPARATOR;
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    foreach ($files as $f) {
        $src = $root . $f;
        $dst = $dir . $f;
        if (!copy($src, $dst)) {
            echo "Gagal menyalin $f ke folder $d\n";
        } else {
            echo "Menyalin $f -> $d/$f\n";
        }
    }
}
echo "Selesai.\n";
