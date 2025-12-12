<?php
require_once __DIR__ . '/../layouts/header.php';

$apiBase = "https://c64c5a7da371.ngrok-free.app";

// ------------------------------------------------------
// 1. Obtener miembros
// ------------------------------------------------------
$ch = curl_init("$apiBase/members");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$responseMembers = curl_exec($ch);
$members = $responseMembers ? json_decode($responseMembers, true) : [];

// ------------------------------------------------------
// 2. Obtener tipos de membresía
// ------------------------------------------------------
$ch = curl_init("$apiBase/membership-types");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$responseTypes = curl_exec($ch);
$membershipTypes = $responseTypes ? json_decode($responseTypes, true) : [];
?>

<h2>Registrar Nuevo Pago</h2>

<form method="POST" action="/views/payments/store.php" class="form">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required>
            <option value="">Seleccione un miembro</option>
            <?php foreach ($members as $member): ?>
                <option value="<?= $member['id'] ?>">
                    <?= htmlspecialchars($member['name'] . ' - ' . $member['email']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="membership_type_id">Tipo de Membresía *</label>
        <select id="membership_type_id" name="membership_type_id" required>
            <option value="">Seleccione un tipo</option>

            <?php foreach ($membershipTypes as $type): ?>
                <option value="<?= $type['id'] ?>" data-price="<?= $type['price'] ?>">
                    <?= htmlspecialchars($type['name'] . ' - $' . number_format($type['price'], 2)) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-group">
        <label for="amount">Monto *</label>
        <input type="number" id="amount" name="amount" step="0.01" required>
    </div>

    <div class="form-group">
        <label for="payment_date">Fecha *</label>
        <input type="date" id="payment_date" name="payment_date" required value="<?= date('Y-m-d') ?>">
    </div>

    <div class="form-group">
        <label for="payment_method">Método *</label>
        <select id="payment_method" name="payment_method" required>
            <option value="cash">Efectivo</option>
            <option value="card">Tarjeta</option>
            <option value="transfer">Transferencia</option>
        </select>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary">Registrar Pago</button>
        <a href="/views/payments/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
