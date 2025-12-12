<?php
require_once __DIR__ . '/../layouts/header.php';

// ENDPOINT REMOTO
$apiUrl = "https://c64c5a7da371.ngrok-free.app/instructors";

// ---------------------------
// FUNCION CURL – POST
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
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $code, $error];
}

$success = false;
$error = false;

// ---------------------------------------------
// PROCESAR FORMULARIO
// ---------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "name"           => $_POST['name'],
        "email"          => $_POST['email'],
        "phone"          => $_POST['phone'],
        "specialization" => $_POST['specialization'],
        "hire_date"      => $_POST['hire_date'],
        "status"         => "active"   // o puedes dejarlo dinámico luego
    ];

    list($response, $httpCode, $errorMsg) = httpPost($apiUrl, $data);

    if ($response === false || !in_array($httpCode, [200, 201])) {
        $error = "No se pudo crear el instructor. Error: $errorMsg";
    } else {
        $success = true;
    }
}
?>

<h2>Nuevo Instructor</h2>

<?php if ($success): ?>
    <div class="alert alert-success">Instructor creado correctamente.</div>
    <a href="/views/instructors/index.php" class="btn btn-primary">Volver</a>

<?php else: ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="phone">Teléfono</label>
        <input type="tel" id="phone" name="phone">
    </div>

    <div class="form-group">
        <label for="specialization">Especialización</label>
        <input type="text" id="specialization" name="specialization" placeholder="Ej: Yoga, CrossFit, Pilates">
    </div>

    <div class="form-group">
        <label for="hire_date">Fecha de Contratación *</label>
        <input type="date" id="hire_date" name="hire_date" required value="<?= date('Y-m-d') ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/views/instructors/index.php" class="btn btn-secondary">Cancelar</a>
    </div>

</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
