<?php
/**
 * Vista: Editar Clase (Frontend consumiendo API remota con cURL)
 */

require_once __DIR__ . '/../layouts/header.php';

// BASE API URL
$apiBase = "https://c64c5a7da371.ngrok-free.app/classes";

// Obtener ID desde la URL
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID inválido.</div>";
    require_once __DIR__ . '/../layouts/footer.php';
    exit;
}

// ------------------------------------------------------
// 1. OBTENER DATOS DE LA CLASE USANDO cURL
// ------------------------------------------------------

$classUrl = "$apiBase/$id";

$ch = curl_init($classUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

// Manejo de error cURL
if ($response === false) {
    echo "<div class='alert alert-danger'>No se pudo obtener la información de la clase.</div>";
    require_once __DIR__ . '/../layouts/footer.php';
    exit;
}

$class = json_decode($response, true);

// ------------------------------------------------------
// 2. PROCESAR ENVÍO DEL FORMULARIO (PUT via cURL)
// ------------------------------------------------------

$success = false;
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "name" => $_POST["name"],
        "instructor" => $_POST["instructor"],
        "schedule_time" => $_POST["schedule_time"],
        "schedule_days" => $_POST["schedule_days"],
        "capacity" => $_POST["capacity"],
        "description" => $_POST["description"]
    ];

    // PUT request
    $ch = curl_init($classUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $result = curl_exec($ch);

    if ($result === false) {
        $errorMessage = "No se pudo actualizar la clase.";
    } else {
        $success = true;
        $class = $data; 
    }
}
?>

<h2>Editar Clase</h2>

<?php if ($success): ?>
    <div class="alert alert-success">
        Clase actualizada correctamente.
    </div>
    <a href="/views/classes/index.php" class="btn btn-primary">Volver al listado</a>

<?php else: ?>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($errorMessage) ?>
    </div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label for="name">Nombre de la Clase *</label>
        <input type="text" id="name" name="name" required 
               value="<?= htmlspecialchars($class['name']) ?>">
    </div>

    <div class="form-group">
        <label for="instructor">Instructor *</label>
        <input type="text" id="instructor" name="instructor" required 
               value="<?= htmlspecialchars($class['instructor']) ?>">
    </div>

    <div class="form-group">
        <label for="schedule_time">Horario *</label>
        <input type="time" id="schedule_time" name="schedule_time" required
               value="<?= htmlspecialchars(date('H:i', strtotime($class['schedule_time']))) ?>">
    </div>

    <div class="form-group">
        <label for="schedule_days">Días de la Semana *</label>
        <input type="text" id="schedule_days" name="schedule_days" required
               value="<?= htmlspecialchars($class['schedule_days']) ?>">
    </div>

    <div class="form-group">
        <label for="capacity">Capacidad *</label>
        <input type="number" id="capacity" name="capacity" required min="1"
               value="<?= htmlspecialchars($class['capacity']) ?>">
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?= htmlspecialchars($class['description'] ?? '') ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/views/classes/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
