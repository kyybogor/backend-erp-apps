<?php

require_once __DIR__ . '/controllers/rekapProdukController.php';
require_once __DIR__ . '/models/rekapProduk.php';
require_once __DIR__ . '/../lib/koneksi.php';

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

$controller = new RekapProdukController();
$controller->getRekapHariIni();
