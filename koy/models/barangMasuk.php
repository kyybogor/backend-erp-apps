<?php
class BarangMasuk {
    private $conn;
    private $table = "barang_masuk";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getGudangByUserId($idUser) {
        $sql = "
            SELECT u.id_gudang, g.nm_gudang
            FROM user u
            LEFT JOIN gudang g ON g.id_gudang = u.id_gudang
            WHERE u.id_user = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $idUser, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll($idGudang = null) {
        $sql = "
            SELECT
                bm.*,
                s.nama AS nama_supp,
                u.nm_user,
                u.id_gudang,
                g.nm_gudang
            FROM {$this->table} bm
            LEFT JOIN supplier s ON s.id_supp = bm.id_supp
            LEFT JOIN user u ON u.id_user = bm.id_user
            LEFT JOIN gudang g ON g.id_gudang = u.id_gudang
        ";

        if (!empty($idGudang)) {
            $sql .= " WHERE u.id_gudang = :id_gudang ";
        }

        $sql .= " ORDER BY bm.tgl_masuk DESC, bm.id_barang_masuk DESC ";

        $stmt = $this->conn->prepare($sql);

        if (!empty($idGudang)) {
            $stmt->bindValue(':id_gudang', $idGudang, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "
            SELECT
                bm.*,
                s.nama AS nama_supp,
                u.nm_user,
                u.id_gudang,
                g.nm_gudang
            FROM {$this->table} bm
            LEFT JOIN supplier s ON bm.id_supp = s.id_supp
            LEFT JOIN user u ON bm.id_user = u.id_user
            LEFT JOIN gudang g ON g.id_gudang = u.id_gudang
            WHERE bm.id_barang_masuk = ?
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}
