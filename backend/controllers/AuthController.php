
<?php

require_once __DIR__ . '/../services/AuthService.php';

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login(array $data): array
    {
        $correo = trim($data['correo'] ?? '');
        $password = $data['password'] ?? '';

        if ($correo === '' || $password === '') {
            http_response_code(400);

            return ['mensaje' => 'Complete todos los campos'];
        }

        $usuario = $this->authService->login($correo, $password);

        if (!$usuario) {
            http_response_code(401);

            return ['mensaje' => 'Credenciales incorrectas'];
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo']
        ];

        $_SESSION['last_activity'] = time();

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        

        return [
            'mensaje' => 'Inicio de sesión exitoso',
            'usuario' => $_SESSION['usuario'],
            'csrfToken' => $_SESSION['csrf_token']
        ];
    }

public function check(): array
{
    require_once __DIR__ . '/../middleware/AuthMiddleware.php';

    if (!AuthMiddleware::verificar()) {
        http_response_code(401);

        return ['mensaje' => 'Sesión no válida'];
    }

    return [
        'autenticado' => true,
        'usuario' => AuthMiddleware::usuario(),
        'csrfToken' => $_SESSION['csrf_token']
    ];
}

    public function logout(): array
    {
        require_once __DIR__ . '/../middleware/AuthMiddleware.php';

        if (!AuthMiddleware::verificar()) {
            http_response_code(401);

            return ['mensaje' => 'No existe una sesión activa'];
        }

        $_SESSION = [];

        session_destroy();

        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        return ['mensaje' => 'Sesión cerrada correctamente'];
    }
}
