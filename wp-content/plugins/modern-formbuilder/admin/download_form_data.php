<?php
require_once("../../../../wp-load.php");
$file = plugin_dir_path(__FILE__) . 'mt4_form_backup.json';
header('Content-Description: File Transfer');
header('Content-Disposition: attachment; filename='.basename($file));
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($file));
header("Content-Type: text/json");
readfile($file);
?>