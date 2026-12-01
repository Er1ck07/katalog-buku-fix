<?php

// Fix autoload_classmap.php
$file = 'vendor/composer/autoload_classmap.php';
$content = file_get_contents($file);
$lines = explode("\n", $content);
$newLines = [];
foreach ($lines as $line) {
    if (strpos($line, 'KaryawanController') !== false) continue;
    if (strpos($line, 'ProductController') !== false) continue;
    if (strpos($line, 'MahasiswaController') !== false) continue;
    if (strpos($line, "'App\\Models\\Category'") !== false) continue;
    if (strpos($line, "'App\\Models\\Karyawan'") !== false) continue;
    if (strpos($line, "'App\\Models\\Product'") !== false) continue;
    $newLines[] = $line;
}
file_put_contents($file, implode("\n", $newLines));
echo "Fixed classmap\n";

// Fix autoload_static.php
$file = 'vendor/composer/autoload_static.php';
$content = file_get_contents($file);
$lines = explode("\n", $content);
$newLines = [];
foreach ($lines as $line) {
    if (strpos($line, 'KaryawanController') !== false) continue;
    if (strpos($line, 'ProductController') !== false) continue;
    if (strpos($line, 'MahasiswaController') !== false) continue;
    if (strpos($line, "'App\\Models\\Category'") !== false) continue;
    if (strpos($line, "'App\\Models\\Karyawan'") !== false) continue;
    if (strpos($line, "'App\\Models\\Product'") !== false) continue;
    $newLines[] = $line;
}
file_put_contents($file, implode("\n", $newLines));
echo "Fixed static\n";