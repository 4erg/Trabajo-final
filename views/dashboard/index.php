<section class="page-header">
    <div>
        <h1>Panel principal</h1>
        <p>Resumen de clientes, proyectos y presupuesto administrado.</p>
    </div>
    <div class="user-box">
        <span>Usuario:</span>
        <strong><?= e($_SESSION['user']['name']) ?></strong>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Clientes registrados</span>
        <strong><?= number_format($stats['clientes']) ?></strong>
    </article>
    <article class="stat-card">
        <span>Proyectos totales</span>
        <strong><?= number_format($stats['proyectos']) ?></strong>
    </article>
    <article class="stat-card">
        <span>En proceso</span>
        <strong><?= number_format($stats['enProceso']) ?></strong>
    </article>
    <article class="stat-card">
        <span>Presupuesto total</span>
        <strong>S/ <?= number_format($stats['presupuesto'], 2) ?></strong>
    </article>
</section>

<section class="grid-two">
    <article class="card">
        <h2>Proyectos recientes</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Proyecto</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proyectos as $p): ?>
                        <tr>
                            <td><?= e($p['nombre']) ?></td>
                            <td><?= e($p['cliente_nombre']) ?></td>
                            <td><span class="badge"><?= e($p['estado']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card">
        <h2>Estado de proyectos</h2>
        <div class="status-list">
            <?php foreach ($estados as $estado): ?>
                <div class="status-item">
                    <span><?= e($estado['estado']) ?></span>
                    <strong><?= number_format($estado['total']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="quick-actions">
            <a class="btn btn-primary" href="<?= url('cliente', 'create') ?>">Nuevo cliente</a>
            <a class="btn btn-secondary" href="<?= url('proyecto', 'create') ?>">Nuevo proyecto</a>
        </div>
    </article>
</section>
