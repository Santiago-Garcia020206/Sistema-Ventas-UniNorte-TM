<?php
// Manejo de sesión y protección de páginas internas
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/../model/Usuario.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function destruir_sesion()
{
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// La sesión es válida solo si el usuario sigue existiendo con est = 1 (un usuario eliminado pierde el acceso)
function esta_logueado()
{
    static $validada = null;
    if ($validada !== null) return $validada;
    if (empty($_SESSION['usu_id'])) return $validada = false;
    $u = new Usuario();
    if ($u->usuario_activo((int)$_SESSION['usu_id'])) return $validada = true;
    destruir_sesion();
    return $validada = false;
}

// Token CSRF por sesión
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// En peticiones POST exige el token (cabecera X-CSRF-Token o campo csrf_token)
function requerir_csrf_json()
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return;
    $t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    if (!is_string($t) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $t)) {
        json_out(['success' => false, 'message' => 'La solicitud no es válida. Recargue la página.'], 403);
    }
}

// Para vistas: redirige al login si no hay sesión
function requerir_login()
{
    if (!esta_logueado()) {
        header('Location: ../login/');
        exit;
    }
}

// Para controladores (AJAX): responde 401 en JSON
function requerir_login_json()
{
    if (!esta_logueado()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Sesión no iniciada.']);
        exit;
    }
}

function json_out($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// Para controladores: cualquier error inesperado responde JSON 500 (sin mostrar detalles internos)
function registrar_manejador_json()
{
    set_exception_handler(function ($e) {
        error_log($e->getMessage());
        json_out(['success' => false, 'message' => 'Error al procesar la solicitud.'], 500);
    });
}
