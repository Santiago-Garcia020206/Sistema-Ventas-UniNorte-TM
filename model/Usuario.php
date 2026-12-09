<?php
class Usuario extends Conectar
{
    public function get_usuarios()
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                            FROM tm_usuario WHERE est = 1 ORDER BY usu_id");
        $sql->execute();
        return $sql->fetchAll();
    }

    public function get_usuario_x_id($usu_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT usu_id, usu_nom, usu_sesion FROM tm_usuario WHERE usu_id = ? AND est = 1");
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch();
    }

    // ¿Existe un usuario activo con ese nombre de sesión? (excluye un id al editar)
    public function existe_sesion($usu_sesion, $excluir_id = 0)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT COUNT(*) FROM tm_usuario WHERE usu_sesion = ? AND est = 1 AND usu_id <> ?");
        $sql->bindValue(1, $usu_sesion);
        $sql->bindValue(2, (int)$excluir_id, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() > 0;
    }

    public function usuario_activo($usu_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT COUNT(*) FROM tm_usuario WHERE usu_id = ? AND est = 1");
        $sql->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() > 0;
    }

    public function count_activos()
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT COUNT(*) FROM tm_usuario WHERE est = 1");
        $sql->execute();
        return (int)$sql->fetchColumn();
    }

    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("INSERT INTO tm_usuario (usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                            VALUES (?, ?, ?, ?, NULL, NULL, 1)");
        $sql->bindValue(1, $usu_nom);
        $sql->bindValue(2, $usu_sesion);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
        $sql->bindValue(4, date('Y-m-d H:i:s'));
        return $sql->execute();
    }

    // Si $usu_clave viene vacía, no se modifica la contraseña
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = '')
    {
        $c = parent::conexion(); parent::set_names();
        if ($usu_clave !== '') {
            $sql = $c->prepare("UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = ?
                                WHERE usu_id = ? AND est = 1");
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
            $sql->bindValue(4, date('Y-m-d H:i:s'));
            $sql->bindValue(5, $usu_id, PDO::PARAM_INT);
        } else {
            $sql = $c->prepare("UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, fech_modi = ?
                                WHERE usu_id = ? AND est = 1");
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, date('Y-m-d H:i:s'));
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);
        }
        return $sql->execute();
    }

    // Eliminación lógica: est = 0 y fech_elim
    public function delete_usuario($usu_id)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("UPDATE tm_usuario SET est = 0, fech_elim = ? WHERE usu_id = ? AND est = 1");
        $sql->bindValue(1, date('Y-m-d H:i:s'));
        $sql->bindValue(2, $usu_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Login: solo usuarios activos
    public function get_para_login($usu_sesion)
    {
        $c = parent::conexion(); parent::set_names();
        $sql = $c->prepare("SELECT usu_id, usu_nom, usu_sesion, usu_clave FROM tm_usuario
                            WHERE usu_sesion = ? AND est = 1 LIMIT 1");
        $sql->bindValue(1, $usu_sesion);
        $sql->execute();
        return $sql->fetch();
    }
}
