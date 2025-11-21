<?php
require_once __DIR__ . '/../models/EditUserModel.php';

class EditUserController {

    private $model;

    public function __construct() {
        $this->model = new EditUserModel();
    }

    public function prosesEditUser() {

        $id_user   = $_POST['id_user']   ?? '';
        $nm_user   = $_POST['nm_user']   ?? '';
        $email     = $_POST['email']     ?? '';
        $id_grup   = $_POST['id_grup']   ?? '';
        $id_gudang = $_POST['id_gudang'] ?? '';
        $password  = $_POST['password']  ?? '';

        return $this->model->updateUser($id_user, $nm_user, $email, $id_grup, $id_gudang, $password);
    }
}
