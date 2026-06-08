<section class="page-header">
    <div>
        <h1>Gestión de proyectos</h1>
        <p>Control de proyectos, clientes asociados, fechas, estados y presupuesto.</p>
    </div>
    <a href="<?= url('proyecto', 'create') ?>" class="btn btn-primary">Agregar proyecto</a>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Proyecto</th>
                    <th>Cliente</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th>Presupuesto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proyectos as $proyecto): ?>
                    <tr>
                        <td><?= e((string) $proyecto['id']) ?></td>
                        <td><?= e($proyecto['nombre']) ?></td>
                        <td><?= e($proyecto['cliente_nombre']) ?></td>
                        <td><?= e($proyecto['fecha_inicio']) ?></td>
                        <td><?= e($proyecto['fecha_fin']) ?></td>
                        <td><span class="badge"><?= e($proyecto['estado']) ?></span></td>
                        <td>S/ <?= number_format((float) $proyecto['presupuesto'], 2) ?></td>
                        <td class="actions">
                            <a class="btn btn-small btn-secondary" href="<?= url('proyecto', 'edit', ['id' => $proyecto['id']]) ?>">Editar</a>
                            <form method="POST" action="<?= url('proyecto', 'delete') ?>" onsubmit="return confirm('¿Eliminar proyecto?');">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= e((string) $proyecto['id']) ?>">
                                <button class="btn btn-small btn-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
