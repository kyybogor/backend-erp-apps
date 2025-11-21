<?php
require_once __DIR__ . '/../models/rekapProduk.php';

class RekapProdukController
{
    private RekapProduk $model;

    public function __construct()
    {
        $this->model = new RekapProduk();
    }

    public function getRekapHariIni()
    {
        $date = date("Y-m-d");

        $jenis = $_GET['jenis'] ?? 'user_biasa';  

        if ($jenis === "superadmin") {
            $gudang = null;
        } else {
            if (!isset($_GET['id_gudang'])) {
                echo json_encode([
                    "status" => false,
                    "message" => "id_gudang wajib dikirim untuk user non-superadmin"
                ]);
                return;
            }
            $gudang = (int) $_GET['id_gudang'];
        }

        $masuk = $this->model->getRekapMasuk($date, $gudang);
        $keluar = $this->model->getRekapKeluar($date, $gudang);

        $pemasukan = $this->model->getTotalPemasukan($date, $gudang);
        $pengeluaran = $this->model->getTotalPengeluaran($date, $gudang);

        echo json_encode([
            "status" => "success",
            "tanggal" => $date,
            "jenis" => $jenis,
            "id_gudang" => $gudang,
            "pemasukan_hari_ini" => $pemasukan,
            "pengeluaran_hari_ini" => $pengeluaran,
            "saldo_hari_ini" => $pemasukan - $pengeluaran,
            "masuk" => $masuk,
            "keluar" => $keluar
        ]);
    }
}
