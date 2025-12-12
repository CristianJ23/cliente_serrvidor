<?php
require_once __DIR__ . '/../layouts/header.php';

$baseUrl = "https://c64c5a7da371.ngrok-free.app/instructors";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID inválido.</div>";
    exit;
}

// --------------------------------------
// FUNCIÓN GET (cargar datos del instructor)
// --------------------------------------
function httpGet($url) {
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $code, $error];
}

// --------------------------------------
// FUNCIÓN PUT (actualizar instructor)
// --------------------------------------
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
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $code, $error];
}

// --------------------------------------
// CARGAR INSTRUCTOR EXISTENTE
// --------------------------------------
$serviceUrl = "$baseUrl/$id";

list($response, $code, $err) = httpGet($serviceUrl);

if (!$response || $code !== 200) {
    echo "<div class='alert alert-danger'>No se pudo cargar el instructor. Error: $err</div>";
    exit;
}

$instructor = json_decode($response, true);

// --------------------------------------
// PROCESAR ACTUALIZACIÓN
// --------------------------------------
$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "name"           => $_POST['name'],
        "email"          => $_POST['email'],
        "phone"          => $_POST['phone'],
        "specialization" => $_POST['specialization'],
        "hire_date"      => $_POST['hire_date'],
        "status"         => $_POST['status']
    ];

    list($updateResponse, $updateCode, $updateError) = httpPut($serviceUrl, $data);

    if ($updateCode !== 200) {
        $error = "No se pudo actualizar el instructor. Error: $updateError";
    } else {
        $success = true;
        $instructor = $data; // refrescar datos en pantalla
    }
}

?>

<h2>Editar Instructor</h2>

<?php if ($success): ?>
    <div class="alert alert-success">Instructor actualizado correctamente.</div>
    <a href="/views/instructors/index.php" class="btn btn-primary">Volver</a>

<?php else: ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($instructor['name']) ?>">
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($instructor['email']) ?>">
    </div>

    <div class="form-group">
        <label for="phone">Teléfono</label>
        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($instructor['phone'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="specialization">Especialización</label>
        <input type="text" id="specialization" name="specialization"
               value="<?= htmlspecialchars($instructor['specialization'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="hire_date">Fecha de Contratación *</label>
        <input type="date" id="hire_date" name="hire_date" required 
               value="<?= htmlspecialchars($instructor['hire_date']) ?>">
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required>
            <option value="active" <?= $instructor['status'] === 'active' ? 'selected' : '' ?>>Activo</option>
            <option value="inactive" <?= $instructor['status'] === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/views/instructors/index.php" class="btn btn-secondary">Cancelar</a>
    </div>

</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
