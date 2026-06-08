<section class="page-header">
    <div>
        <h1>Gestión de clientes</h1>
        <p>Registro, modificación, visualización y eliminación de clientes.</p>
    </div>
    <a href="<?= url('cliente', 'create') ?>" class="btn btn-primary">Agregar cliente</a>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>RUC</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= e((string) $cliente['id']) ?></td>
                        <td><?= e($cliente['nombre']) ?></td>
                        <td><?= e($cliente['ruc']) ?></td>
                        <td><?= e($cliente['email']) ?></td>
                        <td><?= e($cliente['telefono']) ?></td>
                        <td><span class="badge"><?= e($cliente['estado']) ?></span></td>
                        <td class="actions">
                            <a class="btn btn-small btn-secondary" href="<?= url('cliente', 'edit', ['id' => $cliente['id']]) ?>">Editar</a>
                            <form method="POST" action="<?= url('cliente', 'delete') ?>" onsubmit="return confirm('¿Eliminar cliente?');">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= e((string) $cliente['id']) ?>">
                                <button class="btn btn-small btn-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
