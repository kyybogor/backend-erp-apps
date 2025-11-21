<?php
class GudangModel
{
    private $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }
    public function getAllGudang(): array
    {
        $query = "SELECT id_gudang, nm_gudang FROM gudang";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
