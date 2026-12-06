<?php 
declare(strict_types=1);

$allowedOrigin = 'http://localhost:4200';
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin !== '' && $origin !== $allowedOrigin) {
    http_response_code(403);
    exit;
}

header("Access-Control-Allow-Origin: {$allowedOrigin}");
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$isSecure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_name('LOGIN_SESSION');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/../controllers/AuthController.php';

function respond(array $data): never
{
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';

    $controller = new AuthController();

    if (in_array($action, ['check', 'logout'], true)) {
        if (
            isset($_SESSION['usuario']) &&
            time() - ($_SESSION['last_activity'] ?? 0) > 1800
        ) {
            $_SESSION = [];
            session_destroy();

            http_response_code(401);
            respond(['mensaje' => 'La sesión ha expirado']);
        }

        if (isset($_SESSION['usuario'])) {
            $_SESSION['last_activity'] = time();
        }
    }

    if ($action === 'login' && $method === 'POST') {
        $data = json_decode(
            file_get_contents('php://input'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {
            http_response_code(400);
            respond(['mensaje' => 'Solicitud inválida']);
        }

        respond($controller->login($data));
    }

    if ($action === 'check' && $method === 'GET') {
        respond($controller->check());
    }

    if ($action === 'logout' && $method === 'POST') {
        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !is_string($sessionToken) ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $csrfToken)
        ) {
            http_response_code(403);
            respond(['mensaje' => 'Token CSRF inválido']);
        }

        respond($controller->logout());
    }

    http_response_code(404);
    respond(['mensaje' => 'Ruta no encontrada']);

} catch (JsonException $error) {
    http_response_code(400);
    respond(['mensaje' => 'El formato JSON no es válido']);

} catch (Throwable $error) {
    error_log($error->getMessage());

    http_response_code(500);
    respond(['mensaje' => 'Error interno del servidor']);
}
