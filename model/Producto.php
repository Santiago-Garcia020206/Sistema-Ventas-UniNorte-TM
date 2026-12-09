<?php
class Producto extends Conectar
{
    // $estado: 1 = activos, 0 = inactivos (eliminados lógicamente), null = todos
    public function get_producto($estado = 1)
    {
        $c = parent::conexion(); parent::set_names();
        $where = ($estado === null) ? "" : "WHERE est = " . ((int)$estado === 0 ? 0 : 1);
        $sql = $c->prepare("SELECT prod_id, prod_nombre, fech_crea, fech_modi, fech_elim, est
                            FROM tm_producto $where ORDER BY prod_id");
        $sql->execute();
        return $sql->fetchAll();
    }

    public function get_producto_x_id($prod_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT prod_id, prod_nombre, fech_crea, fech_modi, fech_elim, est
                            FROM tm_producto WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Producto inactivo (para restaurarlo)
    public function get_inactivo_x_id($prod_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT prod_id, prod_nombre FROM tm_producto WHERE prod_id = ? AND est = 0");
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch();
    }

    // ¿Existe un producto ACTIVO con ese nombre? (la colación ignora mayúsculas/acentos)
    public function existe_nombre($prod_nom, $excluir_id = 0)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT COUNT(*) FROM tm_producto WHERE prod_nombre = ? AND est = 1 AND prod_id <> ?");
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, (int)$excluir_id, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() > 0;
    }

    public function insert_producto($prod_nom)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("INSERT INTO tm_producto (prod_nombre, fech_crea, fech_modi, fech_elim, est)
                            VALUES (?, ?, NULL, NULL, 1)");
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, date('Y-m-d H:i:s'));
        return $sql->execute();
    }

    public function update_producto($prod_id, $prod_nom)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("UPDATE tm_producto SET prod_nombre = ?, fech_modi = ?
                            WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, date('Y-m-d H:i:s'));
        $sql->bindValue(3, $prod_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Eliminación lógica
    public function delete_producto($prod_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("UPDATE tm_producto SET est = 0, fech_elim = ? WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, date('Y-m-d H:i:s'));
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Restaurar un producto eliminado lógicamente: vuelve a est = 1
    public function restaurar_producto($prod_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("UPDATE tm_producto SET est = 1, fech_elim = NULL, fech_modi = ?
                            WHERE prod_id = ? AND est = 0");
        $sql->bindValue(1, date('Y-m-d H:i:s'));
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Últimos productos activos registrados (Dashboard)
    public function get_ultimos($limite = 5)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT prod_id, prod_nombre, fech_crea FROM tm_producto
                            WHERE est = 1 ORDER BY fech_crea DESC, prod_id DESC LIMIT " . (int)$limite);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Estadísticas del Dashboard (consulta SQL a la BD)
    public function get_estadisticas()
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT
                COALESCE(SUM(est = 1), 0) AS activos,
                COALESCE(SUM(est = 0), 0) AS inactivos,
                COUNT(*) AS total
            FROM tm_producto");
        $sql->execute();
        return $sql->fetch();
    }
}
