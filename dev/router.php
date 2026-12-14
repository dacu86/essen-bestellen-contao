<?php
// Nur für die Testumgebung: Der eingebaute PHP-Server liefert vorhandene Dateien selbst aus, alles andere geht an Contao.
$pfad = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ('/' !== $pfad && is_file($_SERVER['DOCUMENT_ROOT'].$pfad)) {
    return false;
}
$_SERVER['SCRIPT_FILENAME'] = $_SERVER['DOCUMENT_ROOT'].'/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'].'/index.php';
