<section class="auth-card">
    <div class="auth-title">
        <div class="auth-logo">TS</div>
        <h1>Iniciar sesión</h1>
        <p>Acceso seguro al sistema de gestión de clientes y proyectos.</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <label>Correo electrónico</label>
        <input type="email" name="email" value="admin@tecnosoluciones.com" required>

        <label>Contraseña</label>
        <input type="password" name="password" value="admin123" required>

        <button type="submit" class="btn btn-primary full">Ingresar</button>
    </form>

    <p class="auth-help">Usuario demo: <strong>admin@tecnosoluciones.com</strong> / <strong>admin123</strong></p>
    <p class="auth-link">¿No tienes cuenta? <a href="<?= url('auth', 'register') ?>">Crear usuario</a></p>
</section>
