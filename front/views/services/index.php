<?php
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Servicios</h2>

<div class="actions">
    <a href="/index.php?controller=service&action=create" class="btn btn-primary">➕ Nuevo Servicio</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio Unitario</th>
            <th>Duración (min)</th>
            <th>Adicional</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay servicios registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['id']); ?></td>
                    <td><?php echo htmlspecialchars($service['name']); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format($service['unit_price'], 2)); ?></td>
                    <td><?php echo htmlspecialchars($service['duration_minutes'] ?? '-'); ?></td>
                    <td><?php echo $service['is_addon'] ? 'Sí' : 'No'; ?></td>
                    <td>
                        <span class="badge badge-<?php 
                            if ($service['status'] === 'available') echo 'success';
                            else if ($service['status'] === 'unavailable') echo 'warning';
                            else echo 'danger'; 
                        ?>">
                            <?php echo htmlspecialchars($service['status']); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=service&action=edit&id=<?php echo $service['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=service&action=delete&id=<?php echo $service['id']; ?>" 
                            class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Está seguro de eliminar este servicio?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>