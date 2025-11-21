<?php
require_once '../lib/koneksi.php';
require_once __DIR__ . '/models/GrupModel.php';
require_once __DIR__ . '/controllers/GrupController.php';

$koneksi = new Koneksi();
$conn    = $koneksi->getKoneksi();

$grupModel      = new GrupModel($conn);
$grupController = new GrupController($grupModel);

$grupController->index();
