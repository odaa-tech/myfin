<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
$db = require_once __DIR__ . '/../config/database.php';

use App\Router;
use App\Controllers\AuthController;

$router = new Router();
$authController = new AuthController($db);

// --- RUTAS PÚBLICAS ---

$router->get('/', function() {
    if (isset($_SESSION['usuario_id'])) {
        header('Location: /myfin/public/dashboard');
        exit;
    }
    echo "<h1>Bienvenidos a MyFin</h1>";
    echo "<a href='/myfin/public/login'>Iniciar Sesión</a> | <a href='/myfin/public/registro'>Registrarse</a>";
});

// Cargar Vista de Login
$router->get('/login', function() use ($router) {
    $registroExitoso = (isset($_GET['registro']) && $_GET['registro'] === 'exitoso');
    // Busca en: views/Login/login.php
    $router->render('Login/login', ['registroExitoso' => $registroExitoso]);
});

$router->post('/login', function() use ($authController) {
    $authController->login();
});

// Cargar Vista de Registro
$router->get('/registro', function() use ($router) {
    // Busca en: views/Login/registro.php
    $router->render('Login/registro');
});

$router->post('/registro', function() use ($authController) {
    $authController->registrar();
});


// --- RUTAS PROTEGIDAS ---

// Cargar Vista de Dashboard pasando el nombre de la sesión
$router->get('/dashboard', function() use ($router) {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /myfin/public/login');
        exit;
    }
    
    // CAMBIO CLAVE: Cambiado a 'Dashboard/dashboard' para mantener tu orden de carpetas modulares
    // Asegúrate de que tu archivo esté en: views/Dashboard/dashboard.php
    $router->render('Dashboard/dashboard', [
        'nombreUsuario' => $_SESSION['usuario_nombre']
    ]);
});

$router->get('/logout', function() use ($authController) {
    $authController->logout();
});

// Arrancar rutas
$router->comprobarRutas();