<?php
header("Content-Type: application/json");
require_once 'controllers/ListUserController.php';

$controller = new ListUserController();
$response = $controller->tampilkanUser();

echo json_encode($response, JSON_PRETTY_PRINT);
?>
