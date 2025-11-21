<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class DeleteUserModel {

    private $conn;
    private $logFile;

    public function __construct() {
        $db = new Koneksi();
        $this->conn = $db->getKoneksi();
        $this->logFile = __DIR__ . '/../delete_log.txt';
    }

    private function writeLog($msg) {
        file_put_contents($this->logFile, date("Y-m-d H:i:s") . " | " . $msg . "\n", FILE_APPEND);
    }

    public function deleteUser($id_user) {

        $this->writeLog("=== REQUEST DELETE USER ===");
        $this->writeLog("USER ID: " . $id_user);

        if ($id_user <= 0) {
            $this->writeLog("ERROR: ID USER TIDAK VALID");
            return "id_tidak_valid";
        }

        try {
            $sql = "DELETE FROM user WHERE id_user = :id_user";
            $this->writeLog("SQL: $sql");

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $this->writeLog("DELETE STATUS: BERHASIL");
                return "berhasil";
            } else {
                $this->writeLog("DELETE STATUS: GAGAL");
                $this->writeLog("ERROR INFO: " . json_encode($stmt->errorInfo()));
                return "gagal";
            }

        } catch (PDOException $e) {
            $this->writeLog("PDO EXCEPTION: " . $e->getMessage());
            return "error";
        }
    }
}
