<?php
/**
 * Vista: Editar Miembro (Frontend consumiendo API remota con cURL)
 */

require_once __DIR__ . '/../layouts/header.php';

// BASE API URL PARA MIEMBROS
$apiBase = "https://c64c5a7da371.ngrok-free.app/members";

// Obtener ID por GET
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID inválido.</div>";
    require_once __DIR__ . '/../layouts/footer.php';
    exit;
}

// ------------------------------------------------------
// 1. OBTENER DATOS DEL MIEMBRO
// ------------------------------------------------------

$memberUrl = "$apiBase/$id";

$ch = curl_init($memberUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

// Manejo de error
if ($response === false) {
    echo "<div class='alert alert-danger'>No se pudo obtener la información del miembro.</div>";
    require_once __DIR__ . '/../layouts/footer.php';
    exit;
}

$member = json_decode($response, true);

if (!$member || isset($member["error"])) {
    echo "<div class='alert alert-danger'>Miembro no encontrado.</div>";
    require_once __DIR__ . '/../layouts/footer.php';
    exit;
}

// ------------------------------------------------------
// 2. PROCESAR ENVÍO DEL FORMULARIO (PUT via cURL)
// ------------------------------------------------------

$success = false;
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "phone" => $_POST["phone"],
        "registration_date" => $_POST["registration_date"],
        "status" => $_POST["status"]
    ];

    // PUT request
    $ch = curl_init($memberUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $result = curl_exec($ch);

    if ($result === false) {
        $errorMessage = "No se pudo actualizar el miembro.";
    } else {
        $success = true;
        $member = $data; // Actualizamos datos para mostrar
    }
}
?>

<h2>Editar Miembro</h2>

<?php if ($success): ?>
    <div class="alert alert-success">
        Miembro actualizado correctamente.
    </div>
    <a href="/views/members/index.php" class="btn btn-primary">Volver al listado</a>

<?php else: ?>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($errorMessage) ?>
    </div>
<?php endif; ?>

<form method="POST" class="form">

    <div class="form-group">
        <label>Nombre *</label>
        <input type="text" name="name" required 
               value="<?= htmlspecialchars($member['name']) ?>">
    </div>

    <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($member['email']) ?>">
    </div>

    <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label>Fecha de Inscripción *</label>
        <input type="date" name="registration_date" required
               value="<?= htmlspecialchars($member['registration_date']) ?>">
    </div>

    <div class="form-group">
        <label>Estado *</label>
        <select name="status" required>
            <option value="active"   <?= $member['status']=='active'?'selected':'' ?>>Activo</option>
            <option value="inactive" <?= $member['status']=='inactive'?'selected':'' ?>>Inactivo</option>
            <option value="suspended" <?= $member['status']=='suspended'?'selected':'' ?>>Suspendido</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/views/members/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
