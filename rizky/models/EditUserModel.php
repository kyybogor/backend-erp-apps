<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class EditUserModel {

    private $conn;
    private $logFile;

    public function __construct() {
        $db = new Koneksi();
        $this->conn = $db->getKoneksi();
        $this->logFile = __DIR__ . '/../edituser_log.txt';
    }

    private function writeLog($msg) {
        file_put_contents($this->logFile, date("Y-m-d H:i:s") . " | " . $msg . "\n", FILE_APPEND);
    }

    public function updateUser($id_user, $nm_user, $email, $id_grup, $id_gudang, $password) {

        $this->writeLog("=== REQUEST MASUK ===");
        $this->writeLog("DATA: " . json_encode(func_get_args()));

        if ($id_user === '' || $nm_user === '' || $email === '') {
            $this->writeLog("ERROR: data_tidak_lengkap");
            return "data_tidak_lengkap";
        }

        $id_grup   = ($id_grup === '') ? null : (int)$id_grup;
        $id_gudang = ($id_gudang === '') ? null : (int)$id_gudang;

        $sql = "UPDATE user SET
                nm_user   = :nm_user,
                email     = :email,
                id_grup   = :id_grup,
                id_gudang = :id_gudang";

        if ($password !== '') {
            $sql .= ", password = :password";
        }

        $sql .= " WHERE id_user = :id_user";

        $this->writeLog("SQL: $sql");

        try {
            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(':nm_user', $nm_user);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':id_grup', $id_grup, $id_grup === null ? \PDO::PARAM_NULL : \PDO::PARAM_INT);
            $stmt->bindValue(':id_gudang', $id_gudang, $id_gudang === null ? \PDO::PARAM_NULL : \PDO::PARAM_INT);
            $stmt->bindValue(':id_user', (int)$id_user, \PDO::PARAM_INT);

            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $this->writeLog("HASHED PASS: $hashed");
                $stmt->bindValue(':password', $hashed);
            }

            if ($stmt->execute()) {
                $this->writeLog("UPDATE: BERHASIL");
                return "berhasil";
            } else {
                $this->writeLog("PDO ERROR: " . json_encode($stmt->errorInfo()));
                return "gagal";
            }

        } catch (\PDOException $e) {
            $this->writeLog("PDO EXCEPTION: " . $e->getMessage());
            return "error";
        }
    }
}
require_once __DIR__ . '/../../lib/koneksi.php';