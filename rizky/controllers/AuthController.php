<?php
class AuthController {
    private $user;

    public function __construct($user) {
        $this->user = $user;
    }

    public function login($username, $password) {
        $result = $this->user->login($username, $password);
        if ($result) {
            return json_encode([
                "status" => true,
                "message" => "Login berhasil",
                "data" => [
                    "id_user" => $result['id_user'],
                    "nm_user" => $result['nm_user'],
                    "email" => $result['email'],
                    "id_grup" => $result['id_grup'],
                    "jenis" => $result['jenis'],
                    "id_gudang" => $result['id_gudang'],
                    "nm_gudang" => $result['nm_gudang']
                ]
            ]);
        } else {
            return json_encode([
                "status" => false,
                "message" => "Username atau password salah"
            ]);
        }
    }
}
?>
