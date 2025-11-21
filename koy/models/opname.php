<?php
class Opname {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    private function generateIdOp(): string {
        $prefix = date('ymd');
        $sql = "SELECT id_op FROM opname WHERE id_op LIKE :prefix ORDER BY id_op DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':prefix' => $prefix . '%']);
        $last = $stmt->fetchColumn();
        if ($last) {
            $lastSeq = (int)substr($last, 6, 4);
            $nextSeq = str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '0001';
        }

        return $prefix . $nextSeq;
    }

    public function insertRow(int $idProduk, int $stokAwal, int $stokBaru, ?int $dibuatOleh): void {
        $idOp = $this->generateIdOp();

        $sql = "INSERT INTO opname (id_op, id_produk, stok_awal, stok_baru, dibuat_oleh)
                VALUES (:id_op, :p, :sa, :sb, :u)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_op' => $idOp,
            ':p' => $idProduk,
            ':sa' => $stokAwal,
            ':sb' => $stokBaru,
            ':u' => $dibuatOleh
        ]);
    }
}
?>