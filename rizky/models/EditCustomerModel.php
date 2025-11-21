<?php
class EditCustomerModel {
    private $conn;
    private $table = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getById($id_cust) {
        $query = "SELECT * FROM {$this->table} WHERE id_cust = :id_cust";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_cust", $id_cust);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCustomer($id_cust, $nama, $no_telp, $alamat, $newImageName = null) {
        $setImage = $newImageName ? ", image = :image" : "";
        $query = "UPDATE {$this->table}
                  SET nama = :nama, no_telp = :no_telp, alamat = :alamat {$setImage}
                  WHERE id_cust = :id_cust";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_cust", $id_cust);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":no_telp", $no_telp);
        $stmt->bindParam(":alamat", $alamat);

        if ($newImageName) {
            $stmt->bindParam(":image", $newImageName);
        }

        return $stmt->execute();
    }
}
?>
