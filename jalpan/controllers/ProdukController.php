<?php
require_once __DIR__ . '/../models/ProdukModel.php';

class ProdukController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new ProdukModel($conn);
    }

    public function handleRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $action = isset($_GET['action']) ? $_GET['action'] : '';

        switch ($method) {
            case 'GET':
                if ($action === 'detail' && isset($_GET['id'])) {
                    $this->getProdukById($_GET['id']);
                } else {
                    $this->getAllProduk();
                }
                break;

            case 'POST':
                if ($action === 'edit' && isset($_GET['id'])) {
                    $this->updateProduk($_GET['id'], $_POST, $_FILES);
                } else {
                    $this->insertProduk();
                }
                break;


            case 'PUT':
                parse_str(file_get_contents("php://input"), $_PUT);
                $id = isset($_GET['id']) ? $_GET['id'] : 0;
                $this->updateProduk($id, $_PUT);
                break;

            case 'DELETE':
                parse_str(file_get_contents("php://input"), $_DELETE);
                $id = isset($_GET['id']) ? $_GET['id'] : 0;
                $this->deleteProduk($id);
                break;

            default:
                echo json_encode(array("error" => "Metode tidak didukung"));
        }
    }

    public function getAllProduk()
{
    // kalau tidak ada id_gudang, ambil semua
    $id_gudang = isset($_GET['id_gudang']) ? $_GET['id_gudang'] : null;

    // ambil semua data tanpa filter
    $data = $this->model->getAllProduk($id_gudang);
    echo json_encode($data);
}


    public function getProdukById($id)
    {
        echo json_encode($this->model->getProdukById($id));
    }

    public function insertProduk()
    {
        $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/api-erp/jalpan/uploads/';
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

        $fileName = '';
        $imgUrl = '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetFilePath = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                // URL lengkap ke file
                $imgUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/api-erp/jalpan/uploads/' . $fileName;
            }
        }
        $gudang = isset($_POST['gudang']) ? $_POST['gudang'] : '';
if (empty($gudang)) {
    echo json_encode(["status" => "failed", "message" => "Gudang tidak ditemukan"]);
    return;
}


        $nm_produk = isset($_POST['nm_produk']) ? $_POST['nm_produk'] : '';
        $qty = isset($_POST['qty']) ? $_POST['qty'] : 0;
        $harga = isset($_POST['harga']) ? $_POST['harga'] : 0;
        $lokasi = isset($_POST['lokasi']) ? $_POST['lokasi'] : '';
        $gudang = isset($_POST['gudang']) ? $_POST['gudang'] : '';

        $data = array(
            'nm_produk' => $nm_produk,
            'qty' => $qty,
            'harga' => $harga,
            'image' => $imgUrl,
            'lokasi' => $lokasi,
            'gudang' => $gudang
        );

        $success = $this->model->insertProduk($data);

        echo json_encode(array(
            'status' => $success ? 'success' : 'failed',
            'image' => $imgUrl
        ));
    }




    public function updateProduk($id, $data, $files)
{
    // 📁 Lokasi folder upload yang benar
    $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/api-erp/jalpan/uploads/';
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $imgUrl = '';

    // 🟢 Ambil data lama
    $old = $this->model->getProdukById($id);
    $oldImg = isset($old['image']) ? $old['image'] : '';

    // 🟢 Kalau ada file baru
    if (isset($files['image']) && $files['image']['error'] == 0) {
        $fileName = time() . '_' . basename($files['image']['name']);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($files['image']['tmp_name'], $targetFilePath)) {

            // ❌ Hapus gambar lama biar gak numpuk
            if (!empty($oldImg)) {
                $oldPath = str_replace(
                    'https://' . $_SERVER['HTTP_HOST'],
                    $_SERVER['DOCUMENT_ROOT'],
                    $oldImg
                );
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // ✅ Simpan URL baru
            $imgUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/api-erp/jalpan/uploads/' . $fileName;
        }
    } else {
        // Tidak ada file baru → pakai gambar lama
        $imgUrl = $oldImg;
    }

    // 🟢 Update ke DB
    $updateData = array(
        'nm_produk' => $data['nm_produk'],
        'qty' => $data['qty'],
        'harga' => $data['harga'],
        'image' => $imgUrl,
        'lokasi' => $data['lokasi'],
        'gudang' => $data['gudang']
    );

    $success = $this->model->updateProduk($id, $updateData);

    echo json_encode(array(
        "status" => $success ? "success" : "failed",
        "image" => $imgUrl
    ));
}




    public function deleteProduk($id)
    {
        $success = $this->model->deleteProduk($id);
        echo json_encode(array("status" => $success ? "success" : "failed"));
    }
}
?>