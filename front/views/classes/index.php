<?php
/**
 * Vista: Lista de Clases (Frontend consumiendo API externa)
 */

// URL de la API expuesta por tu amigo
$apiUrl = "https://c64c5a7da371.ngrok-free.app/classes";

// Obtener datos desde el backend remoto con cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
$response = curl_exec($ch);
// curl_close($ch); // Opcional en PHP 8+

$classes = [];
$errorMessage = "";

if ($response === false) {
    $errorMessage = "Error al conectar con el servidor remoto.";
} else {
    $classes = json_decode($response, true);
}

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Clases</h2>

<div class="actions">
    <!-- 🔥 Nueva ruta correcta (sin controlador local) -->
    <a href="/views/classes/create.php" class="btn btn-primary">➕ Nueva Clase</a>
</div>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($errorMessage) ?>
    </div>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Instructor</th>
            <th>Horario</th>
            <th>Días</th>
            <th>Capacidad</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($classes)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay clases registradas</td>
            </tr>
        <?php else: ?>
            <?php foreach ($classes as $class): ?>
                <tr>
                    <td><?= htmlspecialchars($class['id']) ?></td>
                    <td><?= htmlspecialchars($class['name']) ?></td>
                    <td><?= htmlspecialchars($class['instructor']) ?></td>
                    <td><?= htmlspecialchars(date('H:i', strtotime($class['schedule_time']))) ?></td>
                    <td><?= htmlspecialchars($class['schedule_days']) ?></td>
                    <td><?= htmlspecialchars($class['capacity']) ?></td>

                    <td class="actions-cell">
                        <!-- 🔥 Ruta correcta a editar -->
                        <a href="/views/classes/edit.php?id=<?= $class['id'] ?>" 
                           class="btn btn-sm btn-secondary">
                           Editar
                        </a>

                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
