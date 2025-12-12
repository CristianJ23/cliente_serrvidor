<?php
require_once __DIR__ . '/../layouts/header.php';

// API remota:
$apiUrl = "https://c64c5a7da371.ngrok-free.app/services";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$services = $response ? json_decode($response, true) : [];

$error = $response === false;
?>

<h2>Gestión de Servicios</h2>

<div class="actions">
    <a href="/views/services/create.php" class="btn btn-primary">➕ Nuevo Servicio</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">No se pudieron cargar los servicios.</div>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio Unitario</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($services)): ?>
            <tr><td colspan="5" class="text-center">No hay servicios registrados</td></tr>
        <?php else: ?>
            <?php foreach ($services as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['id']) ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td>$<?= htmlspecialchars($s['unit_price']) ?></td>
                    <td><?= htmlspecialchars($s['description'] ?? '-') ?></td>

                    <td class="actions-cell">
                        <a href="/views/services/edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-secondary">Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
