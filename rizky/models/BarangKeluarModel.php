<?php
class BarangKeluarModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllBarangKeluar() {
        $query = "SELECT 
                    bk.id_barang_keluar,
                    c.nama AS nama_customer,
                    bk.tgl_keluar,
                    bk.disc_persen,
                    bk.disc_nominal,
                    bk.total,
                    u.nm_user
                  FROM barang_keluar bk
                  LEFT JOIN customer c ON bk.id_cust = c.id_cust
                  LEFT JOIN user u ON bk.id_user = u.id_user";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $data = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $id_barang_keluar = $row['id_barang_keluar'];

            $detailQuery = "SELECT 
                                p.nm_produk,
                                dbk.qty,
                                dbk.harga,
                                dbk.total
                            FROM detail_barang_keluar dbk
                            LEFT JOIN tb_produk p ON dbk.id_produk = p.id_produk
                            WHERE dbk.id_barang_keluar = :id_barang_keluar";
            $detailStmt = $this->conn->prepare($detailQuery);
            $detailStmt->bindParam(':id_barang_keluar', $id_barang_keluar);
            $detailStmt->execute();
            $row['detail'] = $detailStmt->fetchAll(PDO::FETCH_ASSOC);

            $data[] = $row;
        }

        return $data;
    }
}
?>
