<?php
header('Content-Type: text/plain');
$tmp = sys_get_temp_dir();
echo 'sapi=' . php_sapi_name() . PHP_EOL;
echo 'upload_max_filesize=' . ini_get('upload_max_filesize') . PHP_EOL;
echo 'post_max_size=' . ini_get('post_max_size') . PHP_EOL;
echo 'upload_tmp_dir=' . var_export(ini_get('upload_tmp_dir'), true) . PHP_EOL;
echo 'sys_temp_dir=' . var_export(ini_get('sys_temp_dir'), true) . PHP_EOL;
echo 'sys_get_temp_dir=' . $tmp . PHP_EOL;
echo 'temp_exists=' . (is_dir($tmp) ? 'yes' : 'no') . PHP_EOL;
echo 'temp_writable=' . (is_writable($tmp) ? 'yes' : 'no') . PHP_EOL;
echo 'TEMP=' . getenv('TEMP') . PHP_EOL;
echo 'TMP=' . getenv('TMP') . PHP_EOL;
echo 'user=' . get_current_user() . PHP_EOL;
$probe = @tempnam($tmp, 'sipb_probe_');
echo 'tempnam=' . ($probe ?: 'FAILED') . PHP_EOL;
if ($probe) { @unlink($probe); }
echo 'ini_file=' . php_ini_loaded_file() . PHP_EOL;
echo 'scanned_ini=' . var_export(php_ini_scanned_files(), true) . PHP_EOL;
echo 'PHPRC=' . getenv('PHPRC') . PHP_EOL;
echo 'PHP_INI_SCAN_DIR=' . getenv('PHP_INI_SCAN_DIR') . PHP_EOL;
