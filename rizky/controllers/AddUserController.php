<?php
require_once __DIR__ . '/../models/AddUserModel.php';

class AddUserController {

    private $model;

    public function __construct() {
        $this->model = new AddUserModel();
    }

    public function prosesTambahUser() {
        $nm_user   = $_POST['nm_user'] ?? '';
        $email     = $_POST['email'] ?? '';
        $id_grup   = $_POST['id_grup'] ?? '';
        $id_gudang = $_POST['id_gudang'] ?? '';
        $password  = $_POST['password'] ?? '';

        return $this->model->insertUser($nm_user, $email, $id_grup, $id_gudang, $password);
    }
}
