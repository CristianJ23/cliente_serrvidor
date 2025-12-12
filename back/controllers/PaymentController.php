<?php

require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Member.php';

class PaymentController {

    private $paymentModel;
    private $memberModel;

    public function __construct() {
        $this->paymentModel = new Payment();
        $this->memberModel = new Member();
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
    }

    /** --------------------------
     * GET /payments
     * Lista todos los pagos
     * -------------------------- */
    public function index() {
        $payments = $this->paymentModel->getAll();
        echo json_encode($payments);
        exit;
    }

    /** --------------------------
     * GET /payments/{id}
     * Obtiene un pago por ID
     * -------------------------- */
    public function show($id) {
        $payment = $this->paymentModel->getById($id);

        if (!$payment) {
            http_response_code(404);
            echo json_encode(["error" => "Payment not found"]);
            exit;
        }

        echo json_encode($payment);
        exit;
    }

    /** --------------------------
     * POST /payments
     * Crea un nuevo pago
     * -------------------------- */
    public function store() {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $id = $this->paymentModel->create($data);

        echo json_encode([
            "message" => "Created",
            "id" => $id
        ]);
        exit;
    }

    /** --------------------------
     * PUT /payments/{id}
     * Actualiza un pago existente
     * -------------------------- */
    public function update($id) {
        $data = $this->getJsonInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(["errors" => $errors]);
            exit;
        }

        $this->paymentModel->update($id, $data);

        echo json_encode(["message" => "Updated"]);
        exit;
    }

    /** --------------------------
     * DELETE /payments/{id}
     * Elimina un pago
     * -------------------------- */
    public function delete($id) {
        $this->paymentModel->delete($id);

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

        if (empty($data['member_id']) || !is_numeric($data['member_id'])) {
            $errors['member_id'] = 'Debe seleccionar un miembro';
        }

        if (empty($data['membership_type_id']) || !is_numeric($data['membership_type_id'])) {
            $errors['membership_type_id'] = 'Debe seleccionar un tipo de membresía';
        }

        if (empty($data['amount']) || !is_numeric($data['amount']) || $data['amount'] <= 0) {
            $errors['amount'] = 'El monto debe ser un número mayor a 0';
        }

        if (empty($data['payment_date'])) {
            $errors['payment_date'] = 'La fecha de pago es requerida';
        }

        return $errors;
    }
}
