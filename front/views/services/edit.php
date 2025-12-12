<?php
require_once __DIR__ . '/../layouts/header.php';

$apiBase = "https://c64c5a7da371.ngrok-free.app/services";

// ---------------------------
//  FUNCIONES CURL
// ---------------------------

function httpGet($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // NO usar curl_close() en PHP 8.5+

    return [$response, $httpCode, $error];
}

function httpPut($url, $data) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $httpCode, $error];
}

// ---------------------------
//  VALIDAR ID
// ---------------------------

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID inválido.</div>";
    exit;
}

$serviceUrl = "$apiBase/$id";

// ---------------------------
//  CONSULTAR SERVICIO DESDE API
// ---------------------------

list($response, $httpCode, $errorMsg) = httpGet($serviceUrl);

if ($response === false || $httpCode !== 200) {
    echo "<div class='alert alert-danger'>No se pudo contactar con el servidor.<br>Detalle: $errorMsg</div>";
    exit;
}

$service = json_decode($response, true);

// ---------------------------
//  PROCESAR ENVÍO DE FORMULARIO
// ---------------------------

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "name" => $_POST['name'],
        "unit_price" => $_POST['unit_price'],
        "description" => $_POST['description']
    ];

    list($result, $putCode, $putError) = httpPut($serviceUrl, $data);

    if ($result === false || $putCode !== 200) {
        $error = "Error al actualizar: $putError";
    } else {
        $success = true;
        $service = $data; // Actualiza valores en pantalla
    }
}
?>

<h2>Editar Servicio</h2>

<?php if ($success): ?>
    <div class="alert alert-success">Servicio actualizado correctamente.</div>
    <a href="/views/services/index.php" class="btn btn-primary">Volver</a>
<?php else: ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label>Nombre *</label>
        <input type="text" name="name" required 
               value="<?= htmlspecialchars($service['name']) ?>">
    </div>

    <div class="form-group">
        <label>Precio Unitario *</label>
        <input type="number" step="0.01" name="unit_price" required
               value="<?= htmlspecialchars($service['unit_price']) ?>">
    </div>

    <div class="form-group">
        <label>Descripción</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary">Actualizar</button>
        <a href="/views/services/index.php" class="btn btn-secondary">Cancelar</a>
    </div>

</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
