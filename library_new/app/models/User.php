<?php
/**
 * Modelo para manejar usuarios
 */
class User {
    private $db;
    
    public function __construct() {
        // ✅ RUTAS CORREGIDAS
        require_once __DIR__ . '/../../config/database.php';
        require_once __DIR__ . '/../core/Database.php';
        $this->db = new Database();
    }
    
    // Buscar usuario por username
    public function findByUsername($username) {
        $sql = "SELECT * FROM USERS WHERE username = :username";
        $stmt = $this->db->executeQuery($sql, ['username' => $username]);
        return $stmt->fetch();
    }
    
    // Buscar usuario por email
    public function findByEmail($email) {
        $sql = "SELECT * FROM USERS WHERE email = :email";
        $stmt = $this->db->executeQuery($sql, ['email' => $email]);
        return $stmt->fetch();
    }
    
    // Crear nuevo usuario
    public function create($userData) {
        // Verificar si username ya existe
        if ($this->findByUsername($userData['username'])) {
            throw new Exception("El nombre de usuario ya está registrado");
        }
        
        // Verificar si email ya existe
        if ($this->findByEmail($userData['email'])) {
            throw new Exception("El email ya está registrado");
        }
        
        // Hash de la contraseña
        $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO USERS (username, password, email, full_name, role) 
                VALUES (:username, :password, :email, :full_name, :role)";
        
        $params = [
            'username' => $userData['username'],
            'password' => $hashedPassword,
            'email' => $userData['email'],
            'full_name' => $userData['full_name'],
            'role' => $userData['role']
        ];
        
        $result = $this->db->executeQuery($sql, $params);
        return $result->rowCount() > 0;
    }
    
    // Verificar credenciales de login
    public function verifyCredentials($username, $password) {
        // Buscar por username primero
        $user = $this->findByUsername($username);
        
        // Si no encuentra por username, buscar por email
        if (!$user) {
            $user = $this->findByEmail($username);
        }
        
        // Verificar si el usuario existe y la contraseña coincide
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    // Obtener todos los usuarios (para admin)
    public function getAll() {
        $sql = "SELECT id_user, username, email, full_name, role, created_at FROM USERS";
        $stmt = $this->db->executeQuery($sql);
        return $stmt->fetchAll();
    }
}