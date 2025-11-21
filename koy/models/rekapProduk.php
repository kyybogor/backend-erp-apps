<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class RekapProduk
{
    private PDO $db;

    public function __construct()
    {
        $koneksi = new Koneksi();
        $this->db = $koneksi->getKoneksi();
    }

    private function gudangFilter(?int $gudang): string
    {
        return $gudang === null ? "" : " AND p.gudang = :gudang ";
    }

    private function bindGudang($st, ?int $gudang)
    {
        if ($gudang !== null) {
            $st->bindValue(':gudang', $gudang, PDO::PARAM_INT);
        }
    }

    public function getRekapMasuk(string $date, ?int $gudang): array
    {
        $sql = "
            SELECT 
                p.nm_produk AS produk,
                SUM(d.qty) AS qty
            FROM detail_barang_masuk d
            JOIN barang_masuk bm ON bm.id_barang_masuk = d.id_barang_masuk
            JOIN tb_produk p ON p.id_produk = d.id_produk
            WHERE bm.tgl_masuk = :tgl
            " . $this->gudangFilter($gudang) . "
            GROUP BY d.id_produk
            ORDER BY produk ASC
        ";

        $st = $this->db->prepare($sql);
        $st->bindValue(':tgl', $date);
        $this->bindGudang($st, $gudang);
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRekapKeluar(string $date, ?int $gudang): array
    {
        $sql = "
            SELECT 
                p.nm_produk AS produk,
                SUM(d.qty) AS qty
            FROM detail_barang_keluar d
            JOIN barang_keluar bk ON bk.id_barang_keluar = d.id_barang_keluar
            JOIN tb_produk p ON p.id_produk = d.id_produk
            WHERE bk.tgl_keluar = :tgl
            " . $this->gudangFilter($gudang) . "
            GROUP BY d.id_produk
            ORDER BY produk ASC
        ";

        $st = $this->db->prepare($sql);
        $st->bindValue(':tgl', $date);
        $this->bindGudang($st, $gudang);
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalPemasukan(string $date, ?int $gudang): float
    {
        $sql = "
            SELECT COALESCE(SUM(bk.total), 0) AS total_pemasukan
            FROM barang_keluar bk
            JOIN detail_barang_keluar d ON d.id_barang_keluar = bk.id_barang_keluar
            JOIN tb_produk p ON p.id_produk = d.id_produk
            WHERE bk.tgl_keluar = :tgl
            " . $this->gudangFilter($gudang);

        $st = $this->db->prepare($sql);
        $st->bindValue(':tgl', $date);
        $this->bindGudang($st, $gudang);
        $st->execute();

        $row = $st->fetch(PDO::FETCH_ASSOC);

        return (float) ($row['total_pemasukan'] ?? 0);
    }

    public function getTotalPengeluaran(string $date, ?int $gudang): float
    {
        $sql = "
            SELECT COALESCE(SUM(bm.net_total), 0) AS total_pengeluaran
            FROM barang_masuk bm
            JOIN detail_barang_masuk d ON d.id_barang_masuk = bm.id_barang_masuk
            JOIN tb_produk p ON p.id_produk = d.id_produk
            WHERE bm.tgl_masuk = :tgl
            " . $this->gudangFilter($gudang);

        $st = $this->db->prepare($sql);
        $st->bindValue(':tgl', $date);
        $this->bindGudang($st, $gudang);
        $st->execute();

        $row = $st->fetch(PDO::FETCH_ASSOC);

        return (float) ($row['total_pengeluaran'] ?? 0);
    }
}
