<?php $isEdit = !empty($proyecto); ?>
<section class="page-header">
    <div>
        <h1><?= $isEdit ? 'Editar proyecto' : 'Nuevo proyecto' ?></h1>
        <p><?= $isEdit ? 'Actualice el proyecto seleccionado.' : 'Registre un nuevo proyecto para un cliente.' ?></p>
    </div>
    <a href="<?= url('proyecto') ?>" class="btn btn-secondary">Volver</a>
</section>

<section class="card form-card">
    <form method="POST" action="<?= $isEdit ? url('proyecto', 'update') : url('proyecto', 'store') ?>" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= e((string) $proyecto['id']) ?>">
        <?php endif; ?>

        <div class="field">
            <label>Cliente</label>
            <select name="cliente_id" required>
                <option value="">Seleccione</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= e((string) $cliente['id']) ?>" <?= ((int)($proyecto['cliente_id'] ?? 0) === (int)$cliente['id']) ? 'selected' : '' ?>>
                        <?= e($cliente['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label>Nombre del proyecto</label>
            <input type="text" name="nombre" value="<?= e($proyecto['nombre'] ?? '') ?>" required>
        </div>

        <div class="field full-row">
            <label>Descripción</label>
            <textarea name="descripcion" rows="4" required><?= e($proyecto['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="field">
            <label>Fecha de inicio</label>
            <input type="date" name="fecha_inicio" value="<?= e($proyecto['fecha_inicio'] ?? date('Y-m-d')) ?>" required>
        </div>

        <div class="field">
            <label>Fecha de fin</label>
            <input type="date" name="fecha_fin" value="<?= e($proyecto['fecha_fin'] ?? date('Y-m-d', strtotime('+30 days'))) ?>" required>
        </div>

        <div class="field">
            <label>Estado</label>
            <select name="estado">
                <?php foreach (['Pendiente', 'En proceso', 'Finalizado', 'Cancelado'] as $estado): ?>
                    <option value="<?= e($estado) ?>" <?= (($proyecto['estado'] ?? 'Pendiente') === $estado) ? 'selected' : '' ?>><?= e($estado) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label>Presupuesto</label>
            <input type="number" name="presupuesto" step="0.01" min="0" value="<?= e((string) ($proyecto['presupuesto'] ?? '0.00')) ?>" required>
        </div>

        <div class="form-actions full-row">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="<?= url('proyecto') ?>">Cancelar</a>
        </div>
    </form>
</section>
