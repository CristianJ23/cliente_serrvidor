<?php
require_once __DIR__ . '/../layouts/header.php';

// ENDPOINT REMOTO
$apiUrl = "https://c64c5a7da371.ngrok-free.app/instructors";

// ---------------------------
// FUNCION CURL – GET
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
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return [$response, $code, $error];
}

// ---------------------------
// OBTENER INSTRUCTORES
// ---------------------------
list($response, $httpCode, $errorMsg) = httpGet($apiUrl);

if ($response === false || $httpCode !== 200) {
    $instructors = [];
    $error = "No se pudo obtener la lista de instructores. Error: $errorMsg";
} else {
    $instructors = json_decode($response, true) ?? [];
}
?>

<h2>Gestión de Instructores</h2>

<div class="actions">
    <a href="/views/instructors/create.php" class="btn btn-primary">➕ Nuevo Instructor</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Especialización</th>
            <th>Fecha Contratación</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

        <?php if (empty($instructors)): ?>
            <tr><td colspan="8" class="text-center">No hay instructores registrados</td></tr>

        <?php else: ?>
            <?php foreach ($instructors as $instructor): ?>
                <tr>
                    <td><?= htmlspecialchars($instructor['id']) ?></td>
                    <td><?= htmlspecialchars($instructor['name']) ?></td>
                    <td><?= htmlspecialchars($instructor['email']) ?></td>
                    <td><?= htmlspecialchars($instructor['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($instructor['specialization'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($instructor['hire_date']) ?></td>

                    <td>
                        <span class="badge badge-<?= $instructor['status'] === 'active' ? 'success' : 'warning' ?>">
                            <?= htmlspecialchars($instructor['status']) ?>
                        </span>
                    </td>

                    <td class="actions-cell">
                        <a href="/views/instructors/edit.php?id=<?= $instructor['id'] ?>" 
                           class="btn btn-sm btn-secondary">Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
