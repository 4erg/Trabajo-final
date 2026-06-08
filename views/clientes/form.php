<?php $isEdit = !empty($cliente); ?>
<section class="page-header">
    <div>
        <h1><?= $isEdit ? 'Editar cliente' : 'Nuevo cliente' ?></h1>
        <p><?= $isEdit ? 'Actualice la información del cliente.' : 'Ingrese los datos del nuevo cliente.' ?></p>
    </div>
    <a href="<?= url('cliente') ?>" class="btn btn-secondary">Volver</a>
</section>

<section class="card form-card">
    <form method="POST" action="<?= $isEdit ? url('cliente', 'update') : url('cliente', 'store') ?>" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= e((string) $cliente['id']) ?>">
        <?php endif; ?>

        <div class="field">
            <label>Nombre de cliente</label>
            <input type="text" name="nombre" value="<?= e($cliente['nombre'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label>RUC</label>
            <input type="text" name="ruc" value="<?= e($cliente['ruc'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label>Correo</label>
            <input type="email" name="email" value="<?= e($cliente['email'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?= e($cliente['telefono'] ?? '') ?>" required>
        </div>

        <div class="field full-row">
            <label>Dirección</label>
            <input type="text" name="direccion" value="<?= e($cliente['direccion'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label>Estado</label>
            <select name="estado">
                <?php foreach (['Activo', 'Inactivo'] as $estado): ?>
                    <option value="<?= e($estado) ?>" <?= (($cliente['estado'] ?? 'Activo') === $estado) ? 'selected' : '' ?>><?= e($estado) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions full-row">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="<?= url('cliente') ?>">Cancelar</a>
        </div>
    </form>
</section>
