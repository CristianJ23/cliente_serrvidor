<?php

require_once __DIR__ . '/../models/Service.php';

class ServiceController {

    private $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
        header("Content-Type: application/json");
    }

    // ============================================
    // GET /index.php?controller=service&action=list
    // ============================================
    public function list() {
        echo json_encode($this->serviceModel->getAll());
    }

    // ===========================================================
    // GET /index.php?controller=service&action=get&id=1
    // ===========================================================
    public function get() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode(["error" => "ID requerido"]);
            return;
        }

        $service = $this->serviceModel->getById($id);

        if (!$service) {
            echo json_encode(["error" => "Servicio no encontrado"]);
            return;
        }

        echo json_encode($service);
    }

    // ============================================
    // POST /index.php?controller=service&action=create
    // ============================================
    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            echo json_encode(["success" => false, "message" => "JSON inválido"]);
            return;
        }

        $errors = $this->validate($data);
        if (!empty($errors)) {
            echo json_encode(["success" => false, "errors" => $errors]);
            return;
        }

        $result = $this->serviceModel->create($data);

        echo json_encode([
            "success" => $result ? true : false
        ]);
    }

    // =============================================================
    // PUT /index.php?controller=service&action=update&id=ID
    // =============================================================
    public function update() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode(["success" => false, "message" => "ID requerido"]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            echo json_encode(["success" => false, "message" => "JSON inválido"]);
            return;
        }

        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            echo json_encode(["success" => false, "errors" => $errors]);
            return;
        }

        $result = $this->serviceModel->update($id, $data);

        echo json_encode([
            "success" => $result ? true : false
        ]);
    }

    // ================================================================
    // DELETE /index.php?controller=service&action=delete&id=ID
    // ================================================================
    public function delete() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode(["success" => false, "message" => "ID requerido"]);
            return;
        }

        $result = $this->serviceModel->delete($id);

        echo json_encode([
            "success" => $result ? true : false
        ]);
    }

    // ============================================
    // VALIDACIONES
    // ============================================
    private function validate($data, $excludeId = null) {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'El nombre es requerido';
        }

        if (empty($data['unit_price']) || !is_numeric($data['unit_price'])) {
            $errors['unit_price'] = 'El precio unitario es inválido';
        }

        return $errors;
    }
}
