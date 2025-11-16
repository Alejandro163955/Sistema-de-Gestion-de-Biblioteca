<?php
/**
 * Controlador para manejar autenticación
 */
class AuthController {
    private $userModel;
    
    public function __construct() {
        // ✅ RUTAS CORREGIDAS
        require_once __DIR__ . '/../models/User.php';
        $this->userModel = new User();
        $this->startSession();
    }
    
    private function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    // Mostrar formulario de registro
    public function showRegister() {
        $this->redirectIfAuthenticated();
        $this->renderView('register', ['errors' => [], 'old' => []]);
    }
    
    // Procesar registro
   public function register() {
    $this->redirectIfAuthenticated();
    
    // DEBUG
    error_log("METHOD: " . $_SERVER['REQUEST_METHOD']);
    if ($_POST) {
        error_log("POST DATA: " . print_r($_POST, true));
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // ... resto del código
            $errors = $this->validateRegister($_POST);
            
            if (empty($errors)) {
                try {
                    $userData = [
                        'username' => trim($_POST['username']),
                        'password' => $_POST['password'],
                        'email' => trim($_POST['email']),
                        'full_name' => trim($_POST['full_name']),
                        'role' => 'reader'
                    ];
                    
                    if ($this->userModel->create($userData)) {
                        $_SESSION['success'] = "¡Registro exitoso! Ahora puedes iniciar sesión.";
                        header('Location: login.php');
                        exit;
                    }
                } catch (Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
            
            $this->renderView('register', [
                'errors' => $errors,
                'old' => $_POST
            ]);
        } else {
            // Si no es POST, mostrar el formulario
            $this->showRegister();
        }
    }
    
    // Mostrar formulario de login
    public function showLogin() {
        $this->redirectIfAuthenticated();
        $this->renderView('login', ['errors' => [], 'old' => []]);
    }
    
    // Procesar login
    public function login() {
        $this->redirectIfAuthenticated();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validateLogin($_POST);
            
            if (empty($errors)) {
                $user = $this->userModel->verifyCredentials(
                    trim($_POST['username']),
                    $_POST['password']
                );
                
                if ($user) {
                    // Iniciar sesión
                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];
                    
                    $_SESSION['success'] = "¡Bienvenido " . $user['full_name'] . "!";
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $errors[] = "Credenciales incorrectas";
                }
            }
            
            $this->renderView('login', [
                'errors' => $errors,
                'old' => $_POST
            ]);
        } else {
            // Si no es POST, mostrar el formulario
            $this->showLogin();
        }
    }
    
    // Cerrar sesión
    public function logout() {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    
    // Validar datos de registro
    private function validateRegister($data) {
        $errors = [];
        
        // Username
        if (empty($data['username'])) {
            $errors[] = "El nombre de usuario es requerido";
        } elseif (strlen($data['username']) < 3) {
            $errors[] = "El usuario debe tener al menos 3 caracteres";
        }
        
        // Email
        if (empty($data['email'])) {
            $errors[] = "El email es requerido";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El formato del email no es válido";
        }
        
        // Password
        if (empty($data['password'])) {
            $errors[] = "La contraseña es requerida";
        } elseif (strlen($data['password']) < 6) {
            $errors[] = "La contraseña debe tener al menos 6 caracteres";
        }
        
        // Full name
        if (empty($data['full_name'])) {
            $errors[] = "El nombre completo es requerido";
        }
        
        return $errors;
    }
    
    // Validar datos de login
    private function validateLogin($data) {
        $errors = [];
        
        if (empty($data['username'])) {
            $errors[] = "El usuario o email es requerido";
        }
        
        if (empty($data['password'])) {
            $errors[] = "La contraseña es requerida";
        }
        
        return $errors;
    }
    
    // Redirigir si ya está autenticado
    private function redirectIfAuthenticated() {
        if (isset($_SESSION['user_id'])) {
            header('Location: dashboard.php');
            exit;
        }
    }
    
    // Renderizar vistas
    private function renderView($view, $data = []) {
        extract($data);
        // ✅ RUTA CORREGIDA
        require_once __DIR__ . "/../views/auth/{$view}.php";
    }
}