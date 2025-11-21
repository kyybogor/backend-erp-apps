<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class AddTransaksiModel {
    public $conn; // dibuat public agar bisa diakses controller

    public function __construct() {
        $database = new Koneksi();
        $this->conn = $database->getKoneksi();
    }

    public function generateIdBarangKeluar() {
        $yy = date('y');
        $mm = date('m');
        $dd = date('d');

        $stmt = $this->conn->prepare("
            SELECT id_barang_keluar 
            FROM barang_keluar
            WHERE LEFT(id_barang_keluar, 4) = :periode
            ORDER BY id_barang_keluar DESC
            LIMIT 1
        ");
        $stmt->execute([':periode' => $yy . $mm]);
        $last = $stmt->fetch(PDO::FETCH_ASSOC);

        $last_number = $last ? intval(substr($last['id_barang_keluar'], -4)) + 1 : 1;
        return sprintf("%s%s%s%04d", $yy, $mm, $dd, $last_number);
    }

    public function generateIdDetailKeluar() {
        $yy = date('y');
        $mm = date('m');

        $stmt = $this->conn->prepare("
            SELECT id_detail_keluar 
            FROM detail_barang_keluar
            WHERE LEFT(id_detail_keluar, 4) = :periode
            ORDER BY id_detail_keluar DESC
            LIMIT 1
        ");
        $stmt->execute([':periode' => $yy . $mm]);
        $last = $stmt->fetch(PDO::FETCH_ASSOC);

        $detail_number = $last ? intval(substr($last['id_detail_keluar'], -4)) + 1 : 1;
        return [$yy, $mm, $detail_number];
    }

    public function insertBarangKeluar($data) {
        $query = "INSERT INTO barang_keluar (
            id_barang_keluar, id_cust, tgl_keluar, id_bank, disc_persen, disc_nominal, total, id_user
        ) VALUES (
            :id_barang_keluar, :id_cust, :tgl_keluar, :id_bank, :disc_persen, :disc_nominal, :total, :id_user
        )";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

public function insertDetailKeluar($id_barang_keluar, $cart) {
    list($yy, $mm, $detail_number) = $this->generateIdDetailKeluar();

    $query = "INSERT INTO detail_barang_keluar (
        id_detail_keluar, id_barang_keluar, id_produk, qty, harga, total
    ) VALUES (
        :id_detail_keluar, :id_barang_keluar, :id_produk, :qty, :harga, :total
    )";

    $stmt = $this->conn->prepare($query);

    foreach ($cart as $item) {
        error_log("=== Proses item: " . json_encode($item));

        if (empty($item['id_produk'])) {
            throw new Exception("ID produk kosong di salah satu item");
        }

        $id_detail_keluar = sprintf("%s%s%04d", $yy, $mm, $detail_number);
        $detail_number++;

        // Cek qty produk (bukan stok)
        $cekQty = $this->conn->prepare("SELECT qty FROM tb_produk WHERE id_produk = :id_produk");
        $cekQty->execute([':id_produk' => $item['id_produk']]);
        $qty = $cekQty->fetchColumn();

        error_log("Cek qty ID {$item['id_produk']}: hasil = " . var_export($qty, true));

        if ($qty === false) {
            throw new Exception("Produk dengan ID {$item['id_produk']} tidak ditemukan");
        }

        if ($qty < $item['qty']) {
            throw new Exception("Stok produk {$item['id_produk']} tidak mencukupi. Sisa: $qty");
        }

        // Simpan detail transaksi
        $stmt->execute([
            ':id_detail_keluar' => $id_detail_keluar,
            ':id_barang_keluar' => $id_barang_keluar,
            ':id_produk' => $item['id_produk'],
            ':qty' => $item['qty'],
            ':harga' => $item['harga'],
            ':total' => $item['total']
        ]);

        // Update qty produk
        $updateQty = $this->conn->prepare("
            UPDATE tb_produk 
            SET qty = qty - :qty 
            WHERE id_produk = :id_produk
        ");
        $updateQty->execute([
            ':qty' => $item['qty'],
            ':id_produk' => $item['id_produk']
        ]);

        error_log("Qty produk {$item['id_produk']} dikurangi sebanyak {$item['qty']}");
    }

    error_log("=== Semua detail barang keluar untuk $id_barang_keluar berhasil diproses ===");

    return true;
}
}
?>
