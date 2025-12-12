<?php

require_once __DIR__ . '/../models/Class.php';

class ClassController {

    private $classModel;

    public function __construct() {
        $this->classModel = new ClassModel();
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
    }

    /** --------------------------
     * GET /classes
     * Lista todas las clases
     * -------------------------- */
    public function index() {
        $classes = $this->classModel->getAll();
        echo json_encode($classes);
        exit;
    }

    /** --------------------------
     * GET /classes/{id}
     * Obtiene una clase por ID
     * -------------------------- */
    public function show($id) {
        $class = $this->classModel->getById($id);

        if (!$class) {
            http_response_code(404);
            echo json_encode(["error" => "Class not found"]);
            exit;
        }

        echo json_encode($class);
        exit;
    }

    /** --------------------------
     * POST /classes
     * Crea una nueva clase
     * -------------------------- */
    public function store() {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $id = $this->classModel->create($data);

        echo json_encode([
            "message" => "Created",
            "id" => $id
        ]);
        exit;
    }

    /** --------------------------
     * PUT /classes/{id}
     * Actualiza clase existente
     * -------------------------- */
    public function update($id) {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $this->classModel->update($id, $data);

        echo json_encode(["message" => "Updated"]);
        exit;
    }

    /** --------------------------
     * DELETE /classes/{id}
     * Elimina una clase
     * -------------------------- */
    public function delete($id) {
        $this->classModel->delete($id);

        echo json_encode(["message" => "Deleted"]);
        exit;
    }

    /** --------------------------
     * Lee JSON del cuerpo
     * -------------------------- */
    private function getJsonInput() {
        return json_decode(file_get_contents("php://input"), true);
    }

    /** --------------------------
     * Validación
     * -------------------------- */
    private function validate($data) {
        $errors = [];

        if (empty($data['name'])) $errors['name'] = "El nombre es requerido";
        if (empty($data['instructor'])) $errors['instructor'] = "El instructor es requerido";
        if (empty($data['schedule_time'])) $errors['schedule_time'] = "El horario es requerido";
        if (empty($data['schedule_days'])) $errors['schedule_days'] = "Los días son requeridos";
        if (empty($data['capacity']) || !is_numeric($data['capacity']) || $data['capacity'] <= 0)
            $errors['capacity'] = "La capacidad debe ser un número mayor a 0";

        return $errors;
    }
}
