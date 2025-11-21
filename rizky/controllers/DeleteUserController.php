<?php
require_once __DIR__ . '/../models/DeleteUserModel.php';

class DeleteUserController {

    private $model;

    public function __construct() {
        $this->model = new DeleteUserModel();
    }

    public function prosesDeleteUser() {
        $id_user = isset($_GET['id_user']) ? intval($_GET['id_user']) : 0;
        return $this->model->deleteUser($id_user);
    }
}
