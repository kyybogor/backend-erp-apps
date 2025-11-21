<?php
class Koneksi {
    private $host = "localhost";
    private $db_name = "pytuzdve_erp";
    private $username = "pytuzdve_erp";
    private $password = "6_X9aW3yTPngjVh";
    private $conn;

    public function getKoneksi() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8");
        } catch (PDOException $e) {
            echo "Koneksi gagal: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>
