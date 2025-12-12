<?php
require_once __DIR__ . '/../models/Service.php';

class ServiceController {
    private $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
        header("Content-Type: application/json");
    }

    public function index() {
        $services = $this->serviceModel->getAll();
        echo json_encode($services);
        exit;
    }

    public function show($id) {
        $service = $this->serviceModel->getById($id);
        if (!$service) {
            http_response_code(404);
            echo json_encode(["error" => "Servicio no encontrado"]);
            exit;
        }
        echo json_encode($service);
        exit;
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(["error" => "JSON inválido"]);
            exit;
        }

        // Validación básica
        $errors = [];
        if (empty($data['name'])) $errors['name'] = 'El nombre es requerido';
        if (empty($data['unit_price']) || !is_numeric($data['unit_price']))
            $errors['unit_price'] = 'Precio unitario inválido';

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $id = $this->serviceModel->create($data);
        echo json_encode(["message" => "Servicio creado", "id" => $id]);
        exit;
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(["error" => "JSON inválido"]);
            exit;
        }

        $errors = [];
        if (empty($data['name'])) $errors['name'] = 'El nombre es requerido';
        if (empty($data['unit_price']) || !is_numeric($data['unit_price']))
            $errors['unit_price'] = 'Precio unitario inválido';

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $this->serviceModel->update($id, $data);
        echo json_encode(["message" => "Servicio actualizado"]);
        exit;
    }

    public function delete($id) {
        $this->serviceModel->delete($id);
        echo json_encode(["message" => "Servicio eliminado"]);
        exit;
    }
}
