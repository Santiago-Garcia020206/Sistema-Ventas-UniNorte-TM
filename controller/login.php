<?php
require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Usuario.php");
registrar_manejador_json();

requerir_csrf_json();
$usuario = new Usuario();
$op = $_GET["op"] ?? "";

switch ($op) {

    case "login":
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave  = (string)($_POST["usu_clave"] ?? "");
        if ($usu_sesion === "" || $usu_clave === "") {
            json_out(array("success" => false, "message" => "Ingrese usuario y contraseña."), 400);
        }
        $row = $usuario->get_para_login($usu_sesion);   // solo usuarios con est = 1
        if (!$row || !password_verify($usu_clave, $row["usu_clave"])) {
            json_out(array("success" => false, "message" => "Usuario o contraseña incorrectos."), 401);
        }
        session_regenerate_id(true);
        unset($_SESSION["csrf_token"]);
        $_SESSION["usu_id"]     = (int)$row["usu_id"];
        $_SESSION["usu_nom"]    = $row["usu_nom"];
        $_SESSION["usu_sesion"] = $row["usu_sesion"];
        json_out(array("success" => true));
        break;

    // Solo disponible mientras NO exista ningún usuario activo (primer uso del sistema)
    case "primer_usuario":
        if ($usuario->count_activos() > 0) {
            json_out(array("success" => false, "message" => "Ya existen usuarios registrados."), 403);
        }
        $usu_nom    = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave  = (string)($_POST["usu_clave"] ?? "");
        if ($usu_nom === "" || $usu_sesion === "" || $usu_clave === "") {
            json_out(array("success" => false, "message" => "Complete todos los campos."), 400);
        }
        if (!preg_match('/^[A-Za-z0-9._-]+$/', $usu_sesion) || mb_strlen($usu_nom) > 150 || mb_strlen($usu_sesion) > 150) {
            json_out(array("success" => false, "message" => "Nombre de sesión inválido."), 400);
        }
        if (strlen($usu_clave) < 6) {
            json_out(array("success" => false, "message" => "La contraseña debe tener al menos 6 caracteres."), 400);
        }
        $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
        json_out(array("success" => true));
        break;

    case "logout":
        destruir_sesion();
        header('Location: ../view/login/');
        exit;

    default:
        json_out(array("success" => false, "message" => "Operación no válida."), 400);
}
