<?php
// Lista de controladores disponibles
$controllersMap = [
    'classes' => ['file' => '../controllers/ClassController.php', 'class' => 'ClassController'],
    'services' => ['file' => '../controllers/ServiceController.php', 'class' => 'ServiceController'],
    'instructors' => ['file' => '../controllers/InstructorController.php', 'class' => 'InstructorController'],
    'members' => ['file' => '../controllers/MemberController.php', 'class' => 'MemberController'],
    'payments' => ['file' => '../controllers/PaymentController.php', 'class' => 'PaymentController']
];

// Parseamos la URI
$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$resource = $uri[0] ?? null;
$id = $uri[1] ?? null;

// Verificamos que exista el controlador
if (!isset($controllersMap[$resource])) {
    http_response_code(404);
    echo json_encode(["error" => "Resource not found"]);
    exit;
}

// Cargamos el archivo del controlador
require_once $controllersMap[$resource]['file'];

// Instanciamos la clase correcta
$controllerClass = $controllersMap[$resource]['class'];
$controller = new $controllerClass();

// Routing RESTful
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if ($id) {
        $controller->show($id);
    } else {
        $controller->index();
    }
} elseif ($method === 'POST') {
    $controller->store();
} elseif ($method === 'PUT' && $id) {
    $controller->update($id);
} elseif ($method === 'DELETE' && $id) {
    $controller->delete($id);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request"]);
}
