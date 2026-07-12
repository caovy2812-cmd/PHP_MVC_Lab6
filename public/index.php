<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/../app/Core/helpers.php';

use App\Core\Router;
use App\Controllers\PatientController;

$router = new Router();

$router->get('/patients', [PatientController::class, 'index']);



$router->get('/health', function() {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'OK', 'database' => 'Connected']);
});



$router->get('/login', function() {
    require_once __DIR__ . '/../app/Views/login.php'; 
});


$router->post('/login', function() {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

   
    if ($username === 'admin' && $password === '123456') {
        $_SESSION['user_id'] = 1; 
        $_SESSION['username'] = $username;
        
        
        header("Location: /patients");
        exit;
    } else {
        $_SESSION['flash']['error'] = "Tài khoản hoặc mật khẩu không chính xác!";
        header("Location: /login");
        exit;
    }
});

$router->get('/logout', function() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();

    header("Location: /login");
    exit;
});


$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = $_SERVER['PATH_INFO'] ?? '/';

$router->dispatch($method, $path);