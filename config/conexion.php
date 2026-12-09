<?php
// Clase encargada de realizar la conexión con la base de datos (PDO + MySQL)
$GLOBALS['CFG'] = file_exists(__DIR__ . '/config.php')
    ? require __DIR__ . '/config.php'
    : require __DIR__ . '/config.example.php';

date_default_timezone_set($GLOBALS['CFG']['timezone'] ?? 'America/Asuncion');

class Conectar
{
    protected $dbh;

    protected function Conexion()
    {
        try {
            $c = $GLOBALS['CFG'];
            $this->dbh = new PDO(
                "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
                $c['db_user'],
                $c['db_pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            return $this->dbh;
        } catch (PDOException $e) {
            error_log('Error BD: ' . $e->getMessage());
            http_response_code(500);
            die('No se pudo conectar con la base de datos.');
        }
    }

    public function set_names()
    {
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }
}
