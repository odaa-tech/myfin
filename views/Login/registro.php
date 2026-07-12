<div class="card card-custom shadow border-0">
    <div class="card-body p-4">
        <h3 class="card-title text-center mb-4">Crear Cuenta</h3>

        <form action="/myfin/public/registro" method="POST">
            <div class="mb-3">
                <label class="form-label">Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" placeholder="Tu nombre" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="Crea una contraseña segura" required>
            </div>
            <button type="submit" class="btn btn-success w-100 py-2">Registrarme</button>
        </form>
        <p class="text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="/myfin/public/login">Inicia sesión</a></p>
    </div>
</div>