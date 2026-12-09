<?php
require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Producto.php");
registrar_manejador_json();

requerir_login_json();
requerir_csrf_json();
$producto = new Producto();
$op = $_GET["op"] ?? "";

switch ($op) {

    case "listar":
        $f = $_GET["estado"] ?? "activos";
        $estado = ($f === "inactivos") ? 0 : (($f === "todos") ? null : 1);
        $data = array();
        foreach ($producto->get_producto($estado) as $row) {
            $id = (int)$row["prod_id"];
            $fmt = function ($d) { return $d ? date('d/m/Y H:i', strtotime($d)) : '-'; };
            if ((int)$row["est"] === 1) {
                $badge = '<span class="badge badge-success">Activo</span>';
                $acc = '<button type="button" onClick="editar(' . $id . ');" class="btn btn-outline-primary btn-icon" title="Editar"><div class="fa fa-edit"></div></button> '
                     . '<button type="button" onClick="eliminar(' . $id . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>';
            } else {
                $badge = '<span class="badge badge-danger">Inactivo</span>';
                $acc = '<button type="button" onClick="restaurar(' . $id . ');" class="btn btn-outline-success btn-icon" title="Restaurar"><div class="fa fa-undo"></div></button>';
            }
            $data[] = array(
                $id,
                htmlspecialchars($row["prod_nombre"], ENT_QUOTES, 'UTF-8'),
                $fmt($row["fech_crea"]),
                $fmt($row["fech_modi"]),
                $fmt($row["fech_elim"]),
                $badge,
                $acc
            );
        }
        json_out(array("sEcho" => 1, "iTotalRecords" => count($data),
                       "iTotalDisplayRecords" => count($data), "aaData" => $data));
        break;

    case "guardaryeditar":
        $prod_id  = (int)($_POST["prod_id"] ?? 0);
        $prod_nom = trim($_POST["prod_nom"] ?? "");
        if ($prod_nom === "") {
            json_out(array("success" => false, "message" => "El nombre del producto es obligatorio."), 400);
        }
        if (mb_strlen($prod_nom) > 150) {
            json_out(array("success" => false, "message" => "El nombre no puede superar los 150 caracteres."), 400);
        }
        if ($producto->existe_nombre($prod_nom, $prod_id)) {
            json_out(array("success" => false, "message" => "Ya existe un producto activo con ese nombre."), 409);
        }
        if ($prod_id === 0) {
            $producto->insert_producto($prod_nom);
        } else {
            if (count($producto->get_producto_x_id($prod_id)) === 0) {
                json_out(array("success" => false, "message" => "El producto no existe."), 404);
            }
            $producto->update_producto($prod_id, $prod_nom);
        }
        json_out(array("success" => true));
        break;

    case "mostrar":
        $datos = $producto->get_producto_x_id((int)($_POST["prod_id"] ?? 0));
        if (count($datos) === 0) {
            json_out(array("success" => false, "message" => "El producto no existe."), 404);
        }
        json_out(array("success" => true, "prod_id" => $datos[0]["prod_id"], "prod_nom" => $datos[0]["prod_nombre"]));
        break;

    case "eliminar":
        $producto->delete_producto((int)($_POST["prod_id"] ?? 0));
        json_out(array("success" => true));
        break;

    case "restaurar":
        $prod_id = (int)($_POST["prod_id"] ?? 0);
        $inactivo = $producto->get_inactivo_x_id($prod_id);
        if (!$inactivo) {
            json_out(array("success" => false, "message" => "El producto no existe o ya está activo."), 404);
        }
        if ($producto->existe_nombre($inactivo["prod_nombre"])) {
            json_out(array("success" => false, "message" => "Ya hay un producto activo con ese nombre. Cambie ese nombre antes de restaurar."), 409);
        }
        $producto->restaurar_producto($prod_id);
        json_out(array("success" => true));
        break;

    default:
        json_out(array("success" => false, "message" => "Operación no válida."), 400);
}
