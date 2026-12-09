<?php
require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Usuario.php");
registrar_manejador_json();

requerir_login_json();
requerir_csrf_json();
$usuario = new Usuario();
$op = $_GET["op"] ?? "";

switch ($op) {

    case "listar":
        $data = array();
        foreach ($usuario->get_usuarios() as $row) {
            $id = (int)$row["usu_id"];
            $sub = array();
            $sub[] = $id;
            $sub[] = htmlspecialchars($row["usu_nom"], ENT_QUOTES, 'UTF-8');
            $sub[] = htmlspecialchars($row["usu_sesion"], ENT_QUOTES, 'UTF-8');
            $sub[] = date('d/m/Y H:i', strtotime($row["fech_crea"]));
            $sub[] = $row["fech_modi"] ? date('d/m/Y H:i', strtotime($row["fech_modi"])) : '-';
            $sub[] = '<span class="badge badge-success">Activo</span>';
            $sub[] = '<button type="button" onClick="editar(' . $id . ');" class="btn btn-outline-primary btn-icon" title="Editar"><div class="fa fa-edit"></div></button> '
                   . '<button type="button" onClick="eliminar(' . $id . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>';
            $data[] = $sub;
        }
        json_out(array("sEcho" => 1, "iTotalRecords" => count($data),
                       "iTotalDisplayRecords" => count($data), "aaData" => $data));
        break;

    case "guardaryeditar":
        $usu_id     = (int)($_POST["usu_id"] ?? 0);
        $usu_nom    = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave  = (string)($_POST["usu_clave"] ?? "");

        if ($usu_nom === "" || $usu_sesion === "") {
            json_out(array("success" => false, "message" => "El nombre y el nombre de sesión son obligatorios."), 400);
        }
        if ($usu_id === 0 && $usu_clave === "") {
            json_out(array("success" => false, "message" => "La contraseña es obligatoria."), 400);
        }
        if (mb_strlen($usu_nom) > 150 || mb_strlen($usu_sesion) > 150) {
            json_out(array("success" => false, "message" => "Nombre y sesión no pueden superar los 150 caracteres."), 400);
        }
        if (!preg_match('/^[A-Za-z0-9._-]+$/', $usu_sesion)) {
            json_out(array("success" => false, "message" => "El nombre de sesión solo admite letras, números, punto, guion y guion bajo."), 400);
        }
        if ($usu_clave !== "" && strlen($usu_clave) < 6) {
            json_out(array("success" => false, "message" => "La contraseña debe tener al menos 6 caracteres."), 400);
        }
        if ($usuario->existe_sesion($usu_sesion, $usu_id)) {
            json_out(array("success" => false, "message" => "El nombre de sesión ya está registrado."), 409);
        }

        if ($usu_id === 0) {
            $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
        } else {
            if (!$usuario->get_usuario_x_id($usu_id)) {
                json_out(array("success" => false, "message" => "El usuario no existe."), 404);
            }
            $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);
            if ($usu_id === (int)$_SESSION["usu_id"]) {   // mantener el nombre en la sesión actualizado
                $_SESSION["usu_nom"] = $usu_nom;
                $_SESSION["usu_sesion"] = $usu_sesion;
            }
        }
        json_out(array("success" => true));
        break;

    case "mostrar":
        $row = $usuario->get_usuario_x_id((int)($_POST["usu_id"] ?? 0));
        if (!$row) {
            json_out(array("success" => false, "message" => "El usuario no existe."), 404);
        }
        // Nunca se devuelve la contraseña
        json_out(array("success" => true, "usu_id" => $row["usu_id"], "usu_nom" => $row["usu_nom"], "usu_sesion" => $row["usu_sesion"]));
        break;

    case "eliminar":
        $usu_id = (int)($_POST["usu_id"] ?? 0);
        if ($usu_id === (int)$_SESSION["usu_id"]) {
            json_out(array("success" => false, "message" => "No puedes eliminar el usuario con el que iniciaste sesión."), 400);
        }
        if ($usuario->count_activos() <= 1) {
            json_out(array("success" => false, "message" => "Debe quedar al menos un usuario activo."), 400);
        }
        $usuario->delete_usuario($usu_id);
        json_out(array("success" => true));
        break;

    default:
        json_out(array("success" => false, "message" => "Operación no válida."), 400);
}
