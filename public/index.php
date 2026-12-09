<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// PHP memproses unggahan file sebelum aplikasi berjalan. Jika folder
// temporer yang dikonfigurasi (mis. lewat php.ini/Herd) belum ada, semua
// unggahan akan gagal dengan UPLOAD_ERR_NO_TMP_DIR. Pastikan folder tersebut
// tersedia saat halaman dimuat agar unggahan berikutnya berhasil.
$uploadTmpDir = ini_get('upload_tmp_dir');
if (is_string($uploadTmpDir) && $uploadTmpDir !== '' && !is_dir($uploadTmpDir)) {
    @mkdir($uploadTmpDir, 0775, true);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
