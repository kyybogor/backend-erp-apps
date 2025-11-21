<?php
require_once '../lib/koneksi.php';
require_once __DIR__ . '/models/GudangModel.php';
require_once __DIR__ . '/controllers/GudangController.php';

$koneksi = new Koneksi();
$conn    = $koneksi->getKoneksi();

$gudangModel      = new GudangModel($conn);
$gudangController = new GudangController($gudangModel);

$gudangController->index();

