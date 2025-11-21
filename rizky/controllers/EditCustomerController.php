<?php
require_once __DIR__ . '/../models/EditCustomerModel.php';

class EditCustomerController {
    private $model;

    public function __construct($db) {
        $this->model = new EditCustomerModel($db);
    }

    public function updateCustomer() {
        if (!isset($_POST['id_cust'], $_POST['nama'], $_POST['no_telp'], $_POST['alamat'])) {
            echo json_encode(["message" => "Data tidak lengkap."]);
            return;
        }

        $id_cust = $_POST['id_cust'];
        $nama = htmlspecialchars($_POST['nama']);
        $no_telp = htmlspecialchars($_POST['no_telp']);
        $alamat = htmlspecialchars($_POST['alamat']);
        $newImageName = null;

        $oldData = $this->model->getById($id_cust);
        if (!$oldData) {
            echo json_encode(["message" => "Customer tidak ditemukan."]);
            return;
        }

        $oldImage = $oldData['image'] ?? 'default.png';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $newImageName = uniqid("cust_") . '.' . $ext;
            $targetPath = $uploadDir . $newImageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                if (!empty($oldImage) && $oldImage !== 'default.png') {
                    $oldPath = $uploadDir . $oldImage;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
            } else {
                echo json_encode(["message" => "Gagal mengupload gambar baru."]);
                return;
            }
        }

        $result = $this->model->updateCustomer($id_cust, $nama, $no_telp, $alamat, $newImageName);

        header('Content-Type: application/json');
        if ($result) {
            echo json_encode(["message" => "Customer berhasil diupdate."]);
        } else {
            echo json_encode(["message" => "Gagal mengupdate customer."]);
        }
    }
}
?>
