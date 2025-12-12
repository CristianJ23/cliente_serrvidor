<?php
require_once __DIR__ . '/../layouts/header.php';

$apiUrl = "https://c64c5a7da371.ngrok-free.app/members";

$success = false;
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "phone" => $_POST["phone"] ?? null,
        "registration_date" => $_POST["registration_date"],
        "status" => "active" // ← CAMPO NECESARIO
    ];

    $ch = curl_init($apiUrl);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($httpCode === 201) {
        header("Location: /views/members/index.php?success=created");
        exit;
    } else {
        $errorMessage = "Error al crear el miembro. Servidor devolvió código $httpCode.";
    }
}
?>

<h2>Nuevo Miembro</h2>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<form method="POST" class="form">
    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="phone">Teléfono</label>
        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="registration_date">Fecha de Inscripción *</label>
        <input type="date" id="registration_date" name="registration_date" required 
               value="<?= htmlspecialchars($_POST['registration_date'] ?? date('Y-m-d')) ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/views/members/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
