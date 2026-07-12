<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyFin - Control Financiero</title>
    <!-- Bootstrap 5 CDN para estilos rápidos y responsivos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card-custom { max-width: 450px; margin: 80px auto; }
    </style>
</head>
<body>

    <!-- Barra de navegación superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="/myfin/public/">💰 MyFin</a>
            <div class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <span class="navbar-text me-3 text-light">Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
                    <a class="btn btn-outline-danger btn-sm" href="/myfin/public/logout">Cerrar Sesión</a>
                <?php else: ?>
                    <a class="nav-link" href="/myfin/public/login">Login</a>
                    <a class="nav-link" href="/myfin/public/registro">Registro</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Contenedor dinámico donde se inyectarán tus vistas -->
    <div class="container my-5">
        <?php echo $contenido; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>