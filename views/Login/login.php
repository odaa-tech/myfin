<div class="card card-custom shadow border-0">
    <div class="card-body p-4">
        <h3 class="card-title text-center mb-4">Iniciar Sesión</h3>

        <?php if (isset($registroExitoso) && $registroExitoso): ?>
            <div class="alert alert-success py-2 text-center">¡Registro exitoso! Ya puedes ingresar.</div>
        <?php endif; ?>

        <form action="/myfin/public/login" method="POST">
            <div class="mb-3">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Entrar al Sistema</button>
        </form>
        <p class="text-center mt-3 mb-0">¿No tienes cuenta? <a href="/myfin/public/registro">Regístrate</a></p>
    </div>
</div>