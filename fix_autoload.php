<?php

// Fix autoload_classmap.php
$file = 'vendor/composer/autoload_classmap.php';
$content = file_get_contents($file);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\KaryawanController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\ProductController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\mahasiswa\\\\MahasiswaController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Category'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Karyawan'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Product'.*\n/m", '', $content);
file_put_contents($file, $content);
echo "Fixed classmap\n";

// Fix autoload_static.php
$file = 'vendor/composer/autoload_static.php';
$content = file_get_contents($file);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\KaryawanController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\ProductController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Http\\\\Controllers\\\\mahasiswa\\\\MahasiswaController'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Category'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Karyawan'.*\n/m", '', $content);
$content = preg_replace("/^\s*'App\\\\Models\\\\Product'.*\n/m", '', $content);
file_put_contents($file, $content);
echo "Fixed static\n";