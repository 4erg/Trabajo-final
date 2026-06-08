<section class="auth-card">
    <div class="auth-title">
        <div class="auth-logo">TS</div>
        <h1>Registro de usuario</h1>
        <p>Cree una cuenta para acceder al sistema web.</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <label>Nombres y apellidos</label>
        <input type="text" name="name" required>

        <label>Correo electrónico</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" minlength="6" required>

        <button type="submit" class="btn btn-primary full">Registrarme</button>
    </form>

    <p class="auth-link"><a href="<?= url('auth', 'login') ?>">Volver al login</a></p>
</section>
