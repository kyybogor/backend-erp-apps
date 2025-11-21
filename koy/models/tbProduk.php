<?php
class TbProduk {
    private PDO $db;

    public function __construct(PDO $db) { 
        $this->db = $db; 
    }

    public function suggest(string $q, ?int $gudangId = null, int $limit = 15): array {
        $sql = "SELECT
                    p.id_produk,
                    p.nm_produk,
                    p.qty,
                    p.gudang AS gudang_id,
                    g.nm_gudang AS gudang_name
                FROM tb_produk p
                LEFT JOIN gudang g ON g.id_gudang = p.gudang
                WHERE p.nm_produk LIKE :q";

        if ($gudangId !== null) {
            $sql .= " AND p.gudang = :gid";
        }

        $sql .= " ORDER BY p.nm_produk ASC
                  LIMIT :lim";

        $stmt = $this->db->prepare($sql);
        $like = "%{$q}%";
        $stmt->bindParam(':q', $like, PDO::PARAM_STR);

        if ($gudangId !== null) {
            $stmt->bindValue(':gid', $gudangId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    public function getByIdForUpdate(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT id_produk, qty, gudang 
             FROM tb_produk 
             WHERE id_produk = :id FOR UPDATE"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateQty(int $id, int $newQty): void {
        $stmt = $this->db->prepare(
            "UPDATE tb_produk SET qty = :q WHERE id_produk = :id"
        );
        $stmt->execute([':q' => $newQty, ':id' => $id]);
    }
}
