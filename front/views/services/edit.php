<?php
require_once __DIR__ . '/../layouts/header.php';

// Asegúrate de usar los datos existentes si no hay POST (primera carga)
$data = $service ?? [];
$data['is_addon'] = $data['is_addon'] ?? 1; // Manejo del booleano en la vista
?>

<h2>Editar Servicio: <?php echo htmlspecialchars($data['name'] ?? ''); ?></h2>

<form method="POST" action="/index.php?controller=service&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id'] ?? ''); ?>">
    
    <?php if (isset($errors['general'])): ?>
        <p class="error-message alert-danger"><?php echo htmlspecialchars($errors['general']); ?></p>
    <?php endif; ?>
    
    <div class="form-group">
        <label for="name">Nombre del Servicio *</label>
        <input type="text" id="name" name="name" required 
               value="<?php echo htmlspecialchars($_POST['name'] ?? $data['name'] ?? ''); ?>"
               class="<?php echo isset($errors['name']) ? 'error' : ''; ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="unit_price">Precio Unitario * ($)</label>
        <input type="number" step="0.01" id="unit_price" name="unit_price" required 
               value="<?php echo htmlspecialchars($_POST['unit_price'] ?? $data['unit_price'] ?? ''); ?>"
               class="<?php echo isset($errors['unit_price']) ? 'error' : ''; ?>">
        <?php if (isset($errors['unit_price'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['unit_price']); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="duration_minutes">Duración (minutos)</label>
        <input type="number" id="duration_minutes" name="duration_minutes" 
               placeholder="Ej: 60"
               value="<?php echo htmlspecialchars($_POST['duration_minutes'] ?? $data['duration_minutes'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? $data['description'] ?? ''); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="is_addon">Servicio Adicional (Complementario)</label>
        <select id="is_addon" name="is_addon">
            <option value="1" <?php echo (($_POST['is_addon'] ?? $data['is_addon']) == '1') ? 'selected' : ''; ?>>Sí</option>
            <option value="0" <?php echo (($_POST['is_addon'] ?? $data['is_addon']) == '0') ? 'selected' : ''; ?>>No (Es un plan principal)</option>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required>
            <?php 
            $statuses = ['available', 'unavailable', 'discontinued'];
            $current_status = $_POST['status'] ?? $data['status'] ?? 'available';
            foreach ($statuses as $s): ?>
                <option value="<?php echo $s; ?>" <?php echo $current_status === $s ? 'selected' : ''; ?>>
                    <?php echo ucfirst($s); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
        <a href="/index.php?controller=service&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>