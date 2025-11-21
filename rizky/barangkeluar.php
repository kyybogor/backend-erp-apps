<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../lib/koneksi.php';
require_once 'controllers/BarangKeluarController.php';

$database = new Koneksi();
$db = $database->getKoneksi();

$controller = new BarangKeluarController($db);
$controller->index();
?>
