<?php

namespace App;

class Router 
{
    private $rutas = [];

    // Registra una ruta de tipo GET
    public function get($ruta, $callback) 
    {
        $this->rutas['GET'][$ruta] = $callback;
    }

    // Registra una ruta de tipo POST (para formularios)
    public function post($ruta, $callback) 
    {
        $this->rutas['POST'][$ruta] = $callback;
    }

    // Compara la URL actual con las rutas registradas y ejecuta la que coincida
    public function comprobarRutas() 
    {
        // Detectamos el método (GET o POST) y limpiamos la URL
        $metodo = $_SERVER['REQUEST_METHOD'];
        
        // Obtenemos la URI y le quitamos los parámetros extras de la URL (lo que va después del ?)
        $urlActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Ajuste para entorno local en subcarpeta (XAMPP /myfin/public/)
        // Esto limpia el prefijo de la subcarpeta para dejar la ruta limpia: "/", "/login", etc.
        $basePath = '/myfin/public';
        if (strpos($urlActual, $basePath) === 0) {
            $urlActual = substr($urlActual, strlen($basePath));
        }

        // Si la URL queda vacía, la tratamos como la raíz "/"
        if (empty($urlActual)) {
            $urlActual = '/';
        }

        // Buscamos si la ruta existe para el método actual
        $fn = $this->rutas[$metodo][$urlActual] ?? null;

        if ($fn) {
            // ¡Coincidencia encontrada! Ejecutamos la función asociada
            call_user_func($fn);
        } else {
            // Si no existe, mandamos un error 404 limpio
            header("HTTP/1.0 404 Not Found");
            echo "<h1>Error 404: Página no encontrada</h1>";
        }
    }

    // Método para cargar una vista y pasarle datos de forma dinámica
    public function render($vista, $datos = []) 
    {
        // 1. Descomprimir los datos en variables normales
        foreach ($datos as $key => $value) {
            $$key = $value;
        }

        // 2. Iniciar el almacenamiento en memoria temporal (Buffer)
        ob_start();

        // Construimos la ruta hacia la vista (Ej: views/Login/login.php)
        $archivoVista = __DIR__ . "/../views/{$vista}.php";

        if (file_exists($archivoVista)) {
            include_once $archivoVista;
        } else {
            // Si no existe, pintamos un mensaje de alerta visible dentro del Layout
            echo "<div class='alert alert-danger'>
                    <strong>Error de Vista:</strong> No se encontró el archivo de formulario en: 
                    <code>" . htmlspecialchars($archivoVista) . "</code><br>
                    Verifica que las mayúsculas de la carpeta coincidan exactamente.
                  </div>";
        }

        // 3. Guardamos el HTML generado en la variable $contenido
        $contenido = ob_get_clean();

        // 4. Cargamos la plantilla general (Ajusta 'Layout' según el nombre exacto de tu carpeta)
        $layoutPath = __DIR__ . "/../views/Layout/layout.php";

        if (file_exists($layoutPath)) {
            include_once $layoutPath;
        } else {
            echo "Error crítico: No se encontró el archivo base del Layout en: " . htmlspecialchars($layoutPath);
        }
    
}
}