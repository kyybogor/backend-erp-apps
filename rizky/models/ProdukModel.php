<?php
class ProdukModel {
    private $conn;

    public function __construct($koneksi) {
        $this->conn = $koneksi;
    }

    public function getAllProduk() {
        try {
            $sql = "
                SELECT 
                    p.id_produk,
                    p.nm_produk,
                    p.qty,
                    p.harga,
                    l.lokasi AS lokasi,
                    g.nm_gudang AS nm_gudang 
                FROM tb_produk p
                LEFT JOIN lokasi l ON p.lokasi = l.id_lokasi
                LEFT JOIN gudang g ON p.gudang = g.id_gudang
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data ?: [];
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage());
            return [];
        }
    }
}
?>