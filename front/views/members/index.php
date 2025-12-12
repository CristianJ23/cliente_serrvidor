<?php
/**
 * Vista: Lista de Miembros (Frontend con API remota)
 */

require_once __DIR__ . '/../layouts/header.php';

// URL base de la API
$apiUrl = "https://c64c5a7da371.ngrok-free.app/members";

// --------------------------------------
// FUNCIÓN GET usando cURL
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

// Solicitar lista de miembros
list($response, $status, $error) = httpGet($apiUrl);

$members = [];

if ($status === 200 && $response) {
    $members = json_decode($response, true);
} else {
    echo "<div class='alert alert-danger'>No se pudieron cargar los miembros. Error: $error</div>";
}
?>

<h2>Gestión de Miembros</h2>

<div class="actions">
    <a href="/views/members/create.php" class="btn btn-primary">➕ Nuevo Miembro</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Fecha Inscripción</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($members)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay miembros registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?= htmlspecialchars($member['id']) ?></td>
                    <td><?= htmlspecialchars($member['name']) ?></td>
                    <td><?= htmlspecialchars($member['email']) ?></td>
                    <td><?= htmlspecialchars($member['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($member['registration_date']) ?></td>

                    <td>
                        <span class="badge badge-<?= $member['status'] === 'active' ? 'success' : 'warning' ?>">
                            <?= htmlspecialchars($member['status']) ?>
                        </span>
                    </td>

                    <td class="actions-cell">
                        <a href="/views/members/edit.php?id=<?= $member['id'] ?>" 
                           class="btn btn-sm btn-secondary">Editar</a>
                        <!-- Eliminación deshabilitada temporalmente -->
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
