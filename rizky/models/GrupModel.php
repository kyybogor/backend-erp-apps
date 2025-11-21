<?php
class GrupModel
{
    private $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }
    public function getAllGrup(): array
    {
        $query = "SELECT id_grup, jenis FROM grup";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
