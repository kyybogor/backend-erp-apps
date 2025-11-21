<?php
class LokasiModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $query = "SELECT lokasi.*, gudang.nm_gudang 
                  FROM lokasi 
                  LEFT JOIN gudang ON lokasi.id_gudang = gudang.id_gudang
                  ORDER BY lokasi.id_lokasi DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($lokasi, $id_gudang) {
        $query = "INSERT INTO lokasi (lokasi, id_gudang) VALUES (:lokasi, :id_gudang)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lokasi', $lokasi);
        $stmt->bindParam(':id_gudang', $id_gudang);
        return $stmt->execute();
    }

    public function update($id, $lokasi, $id_gudang) {
        $query = "UPDATE lokasi SET lokasi = :lokasi, id_gudang = :id_gudang WHERE id_lokasi = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lokasi', $lokasi);
        $stmt->bindParam(':id_gudang', $id_gudang);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM lokasi WHERE id_lokasi = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
