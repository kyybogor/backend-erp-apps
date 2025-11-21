<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class ListUserModel {
    private $conn;

    public function __construct() {
        $database = new Koneksi();
        $this->conn = $database->getKoneksi();
    }

    public function getAllUsers() {
        $query = "
            SELECT 
                u.id_user,
                u.nm_user,
                u.email,
                u.password,
                g.jenis AS grup,
                gd.nm_gudang AS gudang
            FROM user u
            LEFT JOIN grup g ON u.id_grup = g.id_grup
            LEFT JOIN gudang gd ON u.id_gudang = gd.id_gudang
            ORDER BY u.id_user ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
