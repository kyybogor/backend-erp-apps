<?php
class User {
    private $conn;
    private $table_name = "user";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        $query = "
            SELECT 
                u.id_user,
                u.nm_user,
                u.email,
                u.password,
                u.id_grup,
                g.jenis,
                u.id_gudang,
                gd.nm_gudang
            FROM user u
            LEFT JOIN grup g ON u.id_grup = g.id_grup
            LEFT JOIN gudang gd ON u.id_gudang = gd.id_gudang
            WHERE (u.nm_user = :username OR u.email = :username)
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        } else {
            return false;
        }
    }
}
?>
