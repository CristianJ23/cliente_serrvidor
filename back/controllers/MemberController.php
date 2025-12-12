<?php

require_once __DIR__ . '/../models/Member.php';

class MemberController {

    private $memberModel;

    public function __construct() {
        $this->memberModel = new Member();
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
    }

    /** --------------------------
     * GET /members
     * Lista todos los miembros
     * -------------------------- */
    public function index() {
        $members = $this->memberModel->getAll();
        echo json_encode($members);
        exit;
    }

    /** --------------------------
     * GET /members/{id}
     * Obtiene un miembro por ID
     * -------------------------- */
    public function show($id) {
        $member = $this->memberModel->getById($id);

        if (!$member) {
            http_response_code(404);
            echo json_encode(["error" => "Member not found"]);
            exit;
        }

        echo json_encode($member);
        exit;
    }

    /** --------------------------
     * POST /members
     * Crea un nuevo miembro
     * -------------------------- */
    public function store() {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $id = $this->memberModel->create($data);

        echo json_encode([
            "message" => "Created",
            "id" => $id
        ]);
        exit;
    }

    /** --------------------------
     * PUT /members/{id}
     * Actualiza un miembro existente
     * -------------------------- */
    public function update($id) {
        $data = $this->getJsonInput();
        $errors = $this->validate($data, $id);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $this->memberModel->update($id, $data);

        echo json_encode(["message" => "Updated"]);
        exit;
    }

    /** --------------------------
     * DELETE /members/{id}
     * Elimina un miembro
     * -------------------------- */
    public function delete($id) {
        $this->memberModel->delete($id);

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
        } elseif ($this->memberModel->emailExists($data['email'], $excludeId)) {
            $errors['email'] = 'El email ya está registrado';
        }

        if (empty($data['registration_date'])) {
            $errors['registration_date'] = 'La fecha de inscripción es requerida';
        }

        return $errors;
    }
}
