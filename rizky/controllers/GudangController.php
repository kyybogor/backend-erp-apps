<?php
require_once __DIR__ . '/../models/GudangModel.php';

class GudangController
{
    private $gudangModel;

    public function __construct(GudangModel $gudangModel)
    {
        $this->gudangModel = $gudangModel;
    }
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $data = $this->gudangModel->getAllGudang();

            echo json_encode($data);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
