<?php
require_once __DIR__ . "/../models/AddCustomerModel.php";

class CustomerController {
    private $model;

    public function __construct($db) {
        $this->model = new CustomerModel($db);
    }

    public function addCustomer() {
        if (!isset($_POST['nama'], $_POST['no_telp'], $_POST['alamat'])) {
            echo json_encode(["message" => "Data tidak lengkap"]);
            return;
        }

        $nama = htmlspecialchars($_POST['nama']);
        $no_telp = htmlspecialchars($_POST['no_telp']);
        $alamat = htmlspecialchars($_POST['alamat']);
        $imageName = "default.png";

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . "/../uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $imageName = uniqid("cust_") . "." . $ext;
            $targetPath = $uploadDir . $imageName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                echo json_encode(["message" => "Gagal upload gambar"]);
                return;
            }
        }

        if ($this->model->create($nama, $no_telp, $alamat, $imageName)) {
            echo json_encode(["message" => "Customer berhasil ditambahkan"]);
        } else {
            echo json_encode(["message" => "Gagal menambah customer"]);
        }
    }

    public function getAllCustomers() {
        $result = $this->model->getAll();
        echo json_encode($result);
    }
}
?>
