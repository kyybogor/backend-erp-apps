<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class AddUserModel {

    private $conn;
    private $logFile;

    public function __construct() {
        $db = new Koneksi();
        $this->conn = $db->getKoneksi();
        $this->logFile = __DIR__ . '/../log_adduser.txt';
    }

    private function logWrite($msg) {
        file_put_contents($this->logFile, date("Y-m-d H:i:s") . " | " . $msg . "\n", FILE_APPEND);
    }

    public function insertUser($nm_user, $email, $id_grup, $id_gudang, $password) {

        if (empty($nm_user) || empty($email) || empty($id_grup) || empty($id_gudang) || empty($password)) {
            $this->logWrite("GAGAL: field kosong");
            return "field_tidak_lengkap";
        }

        try {
            $hashedPass = password_hash($password, PASSWORD_BCRYPT);

            $sql = "INSERT INTO user (nm_user, email, id_grup, id_gudang, password)
                    VALUES (:nm_user, :email, :id_grup, :id_gudang, :password)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':nm_user', $nm_user);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id_grup', $id_grup);
            $stmt->bindParam(':id_gudang', $id_gudang);
            $stmt->bindParam(':password', $hashedPass);

            if ($stmt->execute()) {
                $this->logWrite("BERHASIL: Insert user $nm_user");
                return "berhasil";
            } else {
                $this->logWrite("GAGAL: Execute query");
                return "gagal";
            }

        } catch (PDOException $e) {
            $this->logWrite("PDO ERROR: " . $e->getMessage());
            return "error";
        }
    }
}
