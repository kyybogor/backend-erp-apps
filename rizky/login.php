<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

require_once "../lib/koneksi.php";
require_once "models/User.php";
require_once "controllers/AuthController.php";

$db = (new Koneksi())->getKoneksi();
$user = new User($db);
$auth = new AuthController($user);

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(["status" => false, "message" => "Body bukan JSON"]);
    exit;
}

$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode(["status" => false, "message" => "Username dan password wajib diisi"]);
    exit;
}

if (ob_get_length()) { ob_clean(); }

echo $auth->login($username, $password);
