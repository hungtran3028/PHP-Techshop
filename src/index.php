<?php
// =============================================
// CORS Headers - Cho phép frontend gọi API
// =============================================
$allowedOrigins = [
    'http://localhost',
    'http://localhost:3000',
    'http://localhost:5500',
    'http://localhost:8080',
    'http://127.0.0.1',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:5500',
    'http://127.0.0.1:8080'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

// Autoload Composer (cho JWT)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

require_once 'app/helpers/SessionHelper.php';
require_once 'app/helpers/FlashHelper.php';

// Lấy URL từ query string
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Xác định controller từ URL
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';

// Xác định action từ URL
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// =============================================
// ROUTING CHO API (Bài 5 + Bài 6)
// URL: /api/product, /api/category
// =============================================
if (strtolower($url[0] ?? '') === 'api' && isset($url[1])) {
    // Intercept /api/auth/login
    if (strtolower($url[1]) === 'auth' && isset($url[2]) && strtolower($url[2]) === 'login') {
        require_once 'app/controllers/AccountController.php';
        $controller = new AccountController();
        $controller->checkLogin_jwt();
        exit;
    }

    $resource = strtolower($url[1]);
    // Không strip 's' cho các resource đặc biệt (không phải dạng plural)
    $noStrip = ['stats', 'auth', 'address', 'class'];
    if (!in_array($resource, $noStrip) && str_ends_with($resource, 's')) {
        $resource = substr($resource, 0, -1);
    }
    $apiControllerName = ucfirst($resource) . 'ApiController';
    $apiControllerFile = 'app/controllers/' . $apiControllerName . '.php';

    if (file_exists($apiControllerFile)) {
        require_once $apiControllerFile;
        $controller = new $apiControllerName();
        $method = $_SERVER['REQUEST_METHOD'];
        $id = $url[2] ?? null;

        switch ($method) {
            case 'GET':
                $action = $id ? 'show' : 'index';
                break;
            case 'POST':
                $action = 'store';
                break;
            case 'PUT':
                $action = $id ? 'update' : null;
                break;
            case 'DELETE':
                $action = $id ? 'destroy' : null;
                break;
            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method Not Allowed']);
                exit;
        }

        if ($action && method_exists($controller, $action)) {
            if ($id) {
                call_user_func_array([$controller, $action], [$id]);
            } else {
                call_user_func_array([$controller, $action], []);
            }
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Action not found']);
        }
        exit;
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'API Controller not found']);
        exit;
    }
}

// =============================================
// ROUTING CHO WEB (Bài 1-4)
// =============================================
$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    include 'app/views/errors/404.php';
    exit;
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    include 'app/views/errors/404.php';
    exit;
}

// Gọi action với các tham số còn lại
call_user_func_array([$controller, $action], array_slice($url, 2));
