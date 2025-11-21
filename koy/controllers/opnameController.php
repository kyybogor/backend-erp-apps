<?php
require_once __DIR__ . '/../models/tbProduk.php';
require_once __DIR__ . '/../models/opname.php';

class OpnameController {
    private PDO $db;
    private TbProduk $produkModel;
    private Opname $opnameModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->produkModel = new TbProduk($db);
        $this->opnameModel = new Opname($db);
    }

    public function suggest(string $q, ?int $gudangId = null): array {
        if (trim($q) === '') return [];

        if ($gudangId !== null) {
            $stmt = $this->db->prepare(
                "SELECT nm_gudang 
                 FROM gudang 
                 WHERE id_gudang = :id 
                 LIMIT 1"
            );
            $stmt->bindValue(':id', $gudangId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch();

            if ($row && strtoupper($row['nm_gudang']) === 'GUDANG UTAMA') {
                $gudangId = null;
            }
        }

        return $this->produkModel->suggest($q, $gudangId, 15);
    }

    public function create(?int $userId, array $items): array {
        if (empty($items)) {
            throw new InvalidArgumentException('Items kosong / payload tidak valid');
        }

        $this->db->beginTransaction();
        try {
            foreach ($items as $it) {
                $idProduk = (int)($it['id_produk'] ?? 0);
                $stokBaru = (int)($it['stok_baru'] ?? 0);
                if ($idProduk <= 0 || $stokBaru < 0) {
                    throw new RuntimeException('Data item tidak valid');
                }

                $row = $this->produkModel->getByIdForUpdate($idProduk);
                if (!$row) throw new RuntimeException("Produk $idProduk tidak ditemukan");
                $stokAwal = (int)$row['qty'];

                $this->opnameModel->insertRow($idProduk, $stokAwal, $stokBaru, $userId);
                $this->produkModel->updateQty($idProduk, $stokBaru);
            }

            $this->db->commit();
            return ['status' => 'ok'];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
