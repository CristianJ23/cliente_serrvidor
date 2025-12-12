<?php
/**
 * Vista: Lista de Pagos consumiendo API remota vía cURL
 */

require_once __DIR__ . '/../layouts/header.php';

$apiBase = "https://c64c5a7da371.ngrok-free.app/payments";

// ------------------------------------------------------
// 1. OBTENER LISTA DE PAGOS DESDE LA API
// ------------------------------------------------------

$ch = curl_init($apiBase);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if ($response === false) {
    $payments = [];
    $errorMessage = "No se pudo conectar con el servidor de pagos.";
} else {
    $payments = json_decode($response, true);
    $errorMessage = "";
}

// ------------------------------------------------------
?>

<h2>Gestión de Pagos</h2>

<div class="actions">
    <a href="/views/payments/create.php" class="btn btn-primary">➕ Registrar Pago</a>
</div>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Email</th>
            <th>Tipo Membresía</th>
            <th>Monto</th>
            <th>Fecha Pago</th>
            <th>Método</th>
        </tr>
    </thead>
    <tbody>

        <?php if (empty($payments)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay pagos registrados</td>
            </tr>

        <?php else: ?>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= htmlspecialchars($payment['id']) ?></td>
                    <td><?= htmlspecialchars($payment['member_name']) ?></td>
                    <td><?= htmlspecialchars($payment['member_email']) ?></td>
                    <td><?= htmlspecialchars($payment['membership_type_name']) ?></td>
                    <td>$<?= number_format($payment['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                    <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
