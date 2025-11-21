<?php
require_once __DIR__ . '/../models/ListUserModel.php';

class ListUserController {
    private $model;

    public function __construct() {
        $this->model = new ListUserModel();
    }

    public function tampilkanUser() {
        try {
            $users = $this->model->getAllUsers();

            // Verifikasi bcrypt (opsional)
            foreach ($users as &$user) {
                $inputPassword = '12345'; // contoh uji, bisa hapus kalau tidak perlu
                $user['password_result'] = password_verify($inputPassword, $user['password']) 
                    ? 'Cocok dengan 12345' 
                    : 'Tidak cocok';
            }

            return [
                "status" => "success",
                "data" => $users
            ];
        } catch (Exception $e) {
            return [
                "status" => "error",
                "message" => $e->getMessage()
            ];
        }
    }
}
?>
