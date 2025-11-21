<?php
require_once __DIR__ . '/../../lib/koneksi.php';

class TambahBarangMasukModel {
    private PDO $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    public function searchSuppliers(string $q, int $limit = 10): array {
        if ($q === '') {
            $sql = "SELECT id_supp, nama FROM supplier ORDER BY nama ASC";
            return $this->db->query($sql)->fetchAll();
        }
        $sql = "SELECT id_supp, nama FROM supplier
                WHERE nama LIKE :q
                ORDER BY nama ASC
                LIMIT :lmt";
        $stmt = $this->db->prepare($sql);
        $like = "%$q%";
        $stmt->bindParam(':q', $like, PDO::PARAM_STR);
        $stmt->bindParam(':lmt', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listProductsByGudang(int $gudangId): array {
        $stmtG = $this->db->prepare(
            "SELECT nm_gudang FROM gudang WHERE id_gudang = :g LIMIT 1"
        );
        $stmtG->bindParam(':g', $gudangId, PDO::PARAM_INT);
        $stmtG->execute();
        $rowG = $stmtG->fetch();
    
        if ($rowG && strtoupper($rowG['nm_gudang']) === 'GUDANG UTAMA') {
            $gudangId = null;
        }
    
        $sql = "
            SELECT p.id_produk, p.nm_produk, p.harga, p.gudang, g.nm_gudang FROM tb_produk p LEFT JOIN gudang g ON g.id_gudang = p.gudang
        ";
    
        if ($gudangId !== null) {
            $sql .= " WHERE p.gudang = :g";
        }
    
        $stmt = $this->db->prepare($sql);
    
        if ($gudangId !== null) {
            $stmt->bindParam(':g', $gudangId, PDO::PARAM_INT);
        }
    
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function listBanks(): array {
        $sql = "SELECT id_bank, nm_bank FROM bank ORDER BY nm_bank ASC";
        return $this->db->query($sql)->fetchAll();
    }

    private function generateIdBarangMasuk(string $tgl): string {
        $prefix = date('ymd', strtotime($tgl));
        $sql = "SELECT MAX(id_barang_masuk) AS maxid
                FROM barang_masuk
                WHERE id_barang_masuk LIKE :pf";
        $stmt = $this->db->prepare($sql);
        $like = $prefix . '%';
        $stmt->bindParam(':pf', $like, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        $last = $row && $row['maxid'] ? (string)$row['maxid'] : null;
        if (!$last) {
            return $prefix . "001";
        }
        $seq = intval(substr($last, 6)) + 1;
        return $prefix . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);
    }

    public function createTransaksi(array $header, array $items): array {
        if (empty($items)) {
            return ["success" => false, "message" => "Items kosong"];
        }

        $this->db->beginTransaction();
        try {
            $tgl = $header['tgl_masuk'] ?? date('Y-m-d');
            $id = $this->generateIdBarangMasuk($tgl);

            $subtotal = 0.0;
            foreach ($items as $it) {
                $qty = (int)$it['qty'];
                $harga = (float)$it['harga'];
                if ($qty <= 0 || $harga <= 0) {
                    throw new Exception("Qty/Harga tidak valid");
                }
                $subtotal += $qty * $harga;
            }

            $disc_persen  = isset($header['disc_persen']) ? (float)$header['disc_persen'] : 0.0;
            $disc_nominal = isset($header['disc_nominal']) ? (float)$header['disc_nominal'] : 0.0;

            if ($disc_persen > 0) {
                $disc_nominal = $subtotal * $disc_persen / 100.0;
            } elseif ($disc_nominal > 0 && $subtotal > 0) {
                $disc_persen = ($disc_nominal / $subtotal) * 100.0;
            } else {
                $disc_persen = 0.0;
                $disc_nominal = 0.0;
            }

            $net_total = max(0.0, $subtotal - $disc_nominal);

            $sqlH = "INSERT INTO barang_masuk
                (id_barang_masuk, id_supp, tgl_masuk, id_bank, disc_persen, disc_nominal, net_total, id_user)
                VALUES (:id, :supp, :tgl, :bank, :dp, :dn, :net, :usr)";
            $stH = $this->db->prepare($sqlH);
            $stH->execute([
                ':id'   => $id,
                ':supp' => (int)$header['id_supp'],
                ':tgl'  => $tgl,
                ':bank' => !empty($header['id_bank']) ? (int)$header['id_bank'] : null,
                ':dp'   => $disc_persen,
                ':dn'   => $disc_nominal,
                ':net'  => $net_total,
                ':usr'  => !empty($header['id_user']) ? (int)$header['id_user'] : null,
            ]);

            $sqlD = "INSERT INTO detail_barang_masuk (id_barang_masuk, id_detail_barang_masuk, id_produk, qty, harga)
                     VALUES (:idbm, :iddet, :prod, :qty, :harga)";
            $stD = $this->db->prepare($sqlD);

            $sqlStock = "UPDATE tb_produk SET qty = qty + :qty WHERE id_produk = :prod";
            $stS = $this->db->prepare($sqlStock);

            $seq = 1;
            foreach ($items as $it) {
                $iddet = $id . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);
                $stD->execute([
                    ':idbm'  => $id,
                    ':iddet' => $iddet,
                    ':prod'  => (int)$it['id_produk'],
                    ':qty'   => (int)$it['qty'],
                    ':harga' => (float)$it['harga'],
                ]);
                $stS->execute([
                    ':qty'  => (int)$it['qty'],
                    ':prod' => (int)$it['id_produk'],
                ]);
                $seq++;
            }

            $this->db->commit();
            return [
                "success"       => true,
                "id_barang_masuk" => $id,
                "subtotal"      => $subtotal,
                "net_total"     => $net_total,
                "disc_persen"   => $disc_persen,
                "disc_nominal"  => $disc_nominal
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ["success" => false, "message" => $e->getMessage()];
        }
    }
}
