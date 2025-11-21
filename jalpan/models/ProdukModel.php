<?php
class ProdukModel
{
    private $conn;
    private $table = "tb_produk";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllProduk($id_gudang = null)
{
    $sql = "SELECT 
                p.id_produk,
                p.nm_produk,
                p.qty,
                p.harga,
                p.image AS image,
                l.lokasi AS lokasi,
                g.nm_gudang AS gudang,
                g.id_gudang
            FROM {$this->table} p
            LEFT JOIN lokasi l ON p.lokasi = l.id_lokasi
            LEFT JOIN gudang g ON p.gudang = g.id_gudang";

    // kalau dikasih id_gudang, baru filter
    if (!empty($id_gudang)) {
        $sql .= " WHERE (g.id_gudang = :id_gudang OR p.gudang = :id_gudang)";
    }

    $sql .= " ORDER BY p.id_produk DESC";

    $stmt = $this->conn->prepare($sql);

    if (!empty($id_gudang)) {
        $stmt->bindParam(':id_gudang', $id_gudang, PDO::PARAM_INT);
    }

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($data as &$row) {
        if (!empty($row['image']) && !preg_match('/^https?:\/\//', $row['image'])) {
            $row['image'] = "https://" . $_SERVER['HTTP_HOST'] . "/api-erp/jalpan/uploads/" . $row['image'];
        }
    }

    return $data;
}


    public function getProdukById($id)
    {
        $sql = "SELECT 
                p.id_produk,
                p.nm_produk,
                p.qty,
                p.harga,
                p.image,
                l.lokasi AS lokasi,
                g.nm_gudang AS gudang
            FROM {$this->table} p
            LEFT JOIN lokasi l ON p.lokasi = l.id_lokasi
            LEFT JOIN gudang g ON p.gudang = g.id_gudang
            WHERE p.id_produk = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data && !empty($data['image']) && !preg_match('/^https?:\/\//', $data['image'])) {
            $data['image'] = "http://" . $_SERVER['HTTP_HOST'] . "/ukom_backend/Api-apps/uploads/" . $data['image'];
        }

        return $data;
    }


    public function insertProduk($data)
    {
        $sql = "INSERT INTO {$this->table} (nm_produk, qty, harga, image, lokasi, gudang)
                VALUES (:nm_produk, :qty, :harga, :image, :lokasi, :gudang)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateProduk($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET nm_produk = :nm_produk,
                    qty = :qty,
                    harga = :harga,
                    image = :image,
                    lokasi = :lokasi,
                    gudang = :gudang
                WHERE id_produk = :id_produk";

        $stmt = $this->conn->prepare($sql);
        $data['id_produk'] = $id;
        return $stmt->execute($data);
    }

    public function deleteProduk($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id_produk = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    
}
?>