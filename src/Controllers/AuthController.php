<?php

namespace App\Controllers;

use App\Models\Usuario;

class AuthController 
{
    private $usuarioModel;

    public function __construct($db) 
    {
        // Inicializamos el modelo pasándole la conexión de la base de datos
        $this->usuarioModel = new Usuario($db);
    }

    // Procesar el registro de usuario
    public function registrar() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($nombre) || empty($email) || empty($password)) {
                echo "<p style='color:red;'>Todos los campos son obligatorios.</p>";
                return;
            }

            // Validar si el email ya existe
            if ($this->usuarioModel->buscarPorEmail($email)) {
                echo "<p style='color:red;'>El correo ya está registrado.</p>";
                return;
            }

            // Intentar registrar
            if ($this->usuarioModel->registrar($nombre, $email, $password)) {
                // Registro exitoso, redirigir al login
                header('Location: /myfin/public/login?registro=exitoso');
                exit;
            } else {
                echo "<p style='color:red;'>Hubo un error al registrar al usuario.</p>";
            }
        }
    }

    // Procesar el inicio de sesión
    public function login() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $usuario = $this->usuarioModel->buscarPorEmail($email);

            // Verificar si el usuario existe y si la contraseña coincide con el hash
            if ($usuario && password_verify($password, $usuario['password'])) {
                
                // MÁGIA DE LA SESIÓN: Guardamos los datos del usuario logueado
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];

                header('Location: /myfin/public/dashboard');
                exit;
            } else {
                echo "<p style='color:red;'>Correo o contraseña incorrectos.</p>";
            }
        }
    }

    // Cerrar sesión
    public function logout() 
    {
        session_destroy();
        header('Location: /myfin/public/login');
        exit;
    }
}