<?php
require_once __DIR__ . '/../models/supplier.php';

class SupplierController {
    private $db;
    private $uploadDir;
    private $publicPrefix = "uploads/suppliers/";

    private $maxUploadBytes = 5 * 1024 * 1024;
    private $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    public function __construct($db) {
        $this->db = $db;
        $this->uploadDir = realpath(__DIR__ . '/../') . '/uploads/suppliers/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function index() {
        $supplier = new Supplier($this->db);
        $stmt = $supplier->getAll();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    private function uploadImage($file) {
        if (!$file || !isset($file['name'])) return null;
        if ($file['error'] !== UPLOAD_ERR_OK) return null;

        if (!empty($file['size']) && $file['size'] > $this->maxUploadBytes) {
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset($this->allowedMimes[$mime])) {
            return null;
        }

        if (!@getimagesize($file['tmp_name'])) {
            return null;
        }

        $ext = $this->allowedMimes[$mime];
        $fileName = uniqid('supp_', true) . '.' . $ext;
        $targetPath = $this->uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $this->publicPrefix . $fileName;
        }
        return null;
    }

    private function deleteImageFile($relativePath) {
        if (!$relativePath) return;
        $abs = realpath(__DIR__ . '/../' . $relativePath);
        $base = realpath($this->uploadDir);
        if ($abs && $base && strpos($abs, $base) === 0 && file_exists($abs)) {
            @unlink($abs);
        }
    }

    public function store($data, $files) {
        $supplier = new Supplier($this->db);
        $supplier->nama   = $data['nama']    ?? '';
        $supplier->no_telp= $data['no_telp'] ?? '';
        $supplier->alamat = $data['alamat']  ?? '';

        $imagePath = $this->uploadImage($files['image'] ?? null);
        $supplier->image = $imagePath ?: null;

        $ok = $supplier->create();
        echo json_encode($ok
            ? ["message" => "Supplier berhasil ditambahkan."]
            : ["message" => "Gagal menambah supplier."]
        );
    }

    public function update($data, $files) {
        $supplier = new Supplier($this->db);
        $supplier->id_supp = $data['id_supp'] ?? null;
        $supplier->nama    = $data['nama']    ?? '';
        $supplier->no_telp = $data['no_telp'] ?? '';
        $supplier->alamat  = $data['alamat']  ?? '';

        if (!$supplier->id_supp) {
            http_response_code(400);
            echo json_encode(["message" => "id_supp wajib ada"]);
            return;
        }

        $old = $supplier->findById($supplier->id_supp);
        if (!$old) {
            http_response_code(404);
            echo json_encode(["message" => "Data supplier tidak ditemukan"]);
            return;
        }
        $oldImage = $old['image'] ?? null;

        if (!empty($files['image']['name'])) {
            $newImage = $this->uploadImage($files['image']);
            if ($newImage) {
                $this->deleteImageFile($oldImage);
                $supplier->image = $newImage;
            } else {
                $supplier->image = $oldImage;
            }
        } else {
            $supplier->image = $data['image_lama'] ?? $oldImage;
        }

        $ok = $supplier->update();
        echo json_encode($ok
            ? ["message" => "Supplier berhasil diperbarui."]
            : ["message" => "Gagal memperbarui supplier."]
        );
    }

    public function destroy($id) {
        $supplier = new Supplier($this->db);
        $old = $supplier->findById($id);
        $oldImage = $old['image'] ?? null;

        $supplier->id_supp = $id;
        $result = $supplier->delete();

        if ($result) {
            $this->deleteImageFile($oldImage);
        }

        echo json_encode([
            "message" => $result ? "Supplier berhasil dihapus." : "Gagal menghapus supplier."
        ]);
    }
    public function cleanupUnusedImages() {
        $stmt = $this->db->prepare("SELECT image FROM supplier WHERE image IS NOT NULL AND image != ''");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $usedAbs = [];
        foreach ($rows as $r) {
            $rel = $r['image'];
            $abs = realpath(__DIR__ . '/../' . $rel);
            if ($abs) $usedAbs[$abs] = true;
        }

        $base = realpath($this->uploadDir);
        $deleted = [];
        if ($base && is_dir($base)) {
            foreach (glob($base . '/*') as $f) {
                if (is_file($f) && !isset($usedAbs[$f])) {
                    @unlink($f);
                    $deleted[] = basename($f);
                }
            }
        }

        echo json_encode([
            'deleted_count' => count($deleted),
            'deleted_files' => $deleted
        ]);
    }
}