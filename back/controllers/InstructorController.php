<?php

require_once __DIR__ . '/../models/Instructor.php';

class InstructorController {

    private $instructorModel;

    public function __construct() {
        $this->instructorModel = new Instructor();
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
    }

    /** --------------------------
     * GET /instructors
     * Lista todos los instructores
     * -------------------------- */
    public function index() {
        $instructors = $this->instructorModel->getAll();
        echo json_encode($instructors);
        exit;
    }

    /** --------------------------
     * GET /instructors/{id}
     * Obtiene un instructor por ID
     * -------------------------- */
    public function show($id) {
        $instructor = $this->instructorModel->getById($id);

        if (!$instructor) {
            http_response_code(404);
            echo json_encode(["error" => "Instructor not found"]);
            exit;
        }

        echo json_encode($instructor);
        exit;
    }

    /** --------------------------
     * POST /instructors
     * Crea un nuevo instructor
     * -------------------------- */
    public function store() {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $id = $this->instructorModel->create($data);

        echo json_encode([
            "message" => "Created",
            "id" => $id
        ]);
        exit;
    }

    /** --------------------------
     * PUT /instructors/{id}
     * Actualiza un instructor existente
     * -------------------------- */
    public function update($id) {
        $data = $this->getJsonInput();
        $errors = $this->validate($data, $id);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $this->instructorModel->update($id, $data);

        echo json_encode(["message" => "Updated"]);
        exit;
    }

    /** --------------------------
     * DELETE /instructors/{id}
     * Elimina un instructor
     * -------------------------- */
    public function delete($id) {
        $this->instructorModel->delete($id);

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
    private function validate($data, $excludeId = null) {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'El nombre es requerido';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'El email es requerido';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido';
        } elseif ($this->instructorModel->emailExists($data['email'], $excludeId)) {
            $errors['email'] = 'El email ya está registrado';
        }

        if (empty($data['hire_date'])) {
            $errors['hire_date'] = 'La fecha de contratación es requerida';
        }

        return $errors;
    }
}
