<?php
require_once __DIR__ . '/../models/GrupModel.php';

class GrupController
{
    private $grupModel;

    public function __construct(GrupModel $grupModel)
    {
        $this->grupModel = $grupModel;
    }
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $data = $this->grupModel->getAllGrup();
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
