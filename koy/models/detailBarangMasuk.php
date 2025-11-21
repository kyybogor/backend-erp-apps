<?php
class DetailBarangMasuk {
    private $conn;
    private $table = "detail_barang_masuk";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getByBarangMasuk($id_barang_masuk) {
        $query = "SELECT d.*, p.nm_produk AS nama_produk
        FROM detail_barang_masuk d
        LEFT JOIN tb_produk p ON d.id_produk = p.id_produk
        WHERE d.id_barang_masuk = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_barang_masuk);
        $stmt->execute();
        return $stmt;
    }
}
