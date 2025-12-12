<?php
require_once __DIR__ . '/../layouts/header.php';

// API base
$apiUrl = "https://c64c5a7da371.ngrok-free.app/services";

// ---------------------------
// FUNCIONES CURL
// ---------------------------

function httpPost($url, $data) {
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $httpCode, $error];
}

// ---------------------------
// ESTADO DE OPERACIÓN
// ---------------------------

$success = false;
$error = false;

// ---------------------------
// SI SE ENVÍA EL FORMULARIO
// ---------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = [
        "name" => $_POST['name'],
        "unit_price" => $_POST['unit_price'],
        "description" => $_POST['description']
    ];

    list($response, $httpCode, $errorMessage) = httpPost($apiUrl, $data);

    if ($response === false || !in_array($httpCode, [200, 201])) {
        $error = "No se pudo crear el servicio. Error: $errorMessage";
    } else {
        $success = true;
    }
}
?>

<h2>Crear Nuevo Servicio</h2>

<?php if ($success): ?>
    <div class="alert alert-success">Servicio creado correctamente.</div>
    <a href="/views/services/index.php" class="btn btn-primary">Volver</a>

<?php else: ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label>Nombre del Servicio *</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Precio Unitario *</label>
        <input type="number" step="0.01" name="unit_price" required>
    </div>

    <div class="form-group">
        <label>Descripción</label>
        <textarea name="description" rows="3"></textarea>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary">Crear</button>
        <a href="/views/services/index.php" class="btn btn-secondary">Cancelar</a>
    </div>

</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
