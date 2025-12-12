<?php
require_once __DIR__ . '/../layouts/header.php';

$apiUrl = "https://c64c5a7da371.ngrok-free.app/classes";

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

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    // curl_close($ch);

    if ($response === false) {
        $errorMessage = "No se pudo comunicar con el servidor: " . $curlError;
    } else {
        $success = true;
    }
}
?>

<h2>Nueva Clase</h2>

<?php if ($success): ?>
    <div class="alert alert-success">Clase creada correctamente.</div>
    <a href="/views/classes/index.php" class="btn btn-primary">Volver al listado</a>

<?php else: ?>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label>Nombre *</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Instructor *</label>
        <input type="text" name="instructor" required>
    </div>

    <div class="form-group">
        <label>Horario *</label>
        <input type="time" name="schedule_time" required>
    </div>

    <div class="form-group">
        <label>Días *</label>
        <input type="text" name="schedule_days" required>
    </div>

    <div class="form-group">
        <label>Capacidad *</label>
        <input type="number" name="capacity" required min="1">
    </div>

    <div class="form-group">
        <label>Descripción</label>
        <textarea name="description"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="/views/classes/index.php" class="btn btn-secondary">Cancelar</a>

</form>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
