<?php
class DeleteCustomer {
    private $conn;
    private $table = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function deleteById($id_cust) {
        $querySelect = "SELECT image FROM {$this->table} WHERE id_cust = :id_cust";
        $stmtSelect = $this->conn->prepare($querySelect);
        $stmtSelect->bindParam(":id_cust", $id_cust);
        $stmtSelect->execute();
        $result = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return false;
        }

        $imageName = $result['image'] ?? '';

        $queryDelete = "DELETE FROM {$this->table} WHERE id_cust = :id_cust";
        $stmtDelete = $this->conn->prepare($queryDelete);
        $stmtDelete->bindParam(":id_cust", $id_cust);

        if ($stmtDelete->execute()) {
            if (!empty($imageName) && $imageName !== "default.png") {
                $filePath = __DIR__ . "/../uploads/" . $imageName;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            return true;
        }

        return false;
    }
}
?>
