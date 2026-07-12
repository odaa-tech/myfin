<?php

namespace App\Models;

use PDO;

class Usuario 
{
    private $db;

    public function __construct($conexionPDO) 
    {
        $this->db = $conexionPDO;
    }

    // Registrar un nuevo usuario
    public function registrar($nombre, $email, $password) 
    {
        // Encriptar la contraseña de forma segura
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password' => $passwordHash
        ]);
    }

    // Buscar un usuario por su email para el login
    public function buscarPorEmail($email) 
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch(); // Retorna el array del usuario o false si no existe
    }
}