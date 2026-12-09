<?php
// Prueba rápida de conexión PDO (útil tras el despliegue). ELIMINAR este archivo cuando termine de probar.
require_once __DIR__ . '/config/conexion.php';
header('Content-Type: text/html; charset=utf-8');
try {
    $cn = new Conectar();
    $pdo = $cn->Conexion();
    $base = $pdo->query('SELECT DATABASE()')->fetchColumn();
    $tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo '<h2>Conexión exitosa</h2><p>Base de datos: ' . htmlspecialchars($base) . '</p>';
    echo '<p>Tablas: ' . htmlspecialchars(implode(', ', $tablas)) . '</p>';
    echo in_array('tm_producto', $tablas) && in_array('tm_usuario', $tablas)
        ? '<p style="color:green">tm_producto y tm_usuario encontradas.</p>'
        : '<p style="color:red">Faltan tablas: importe sql/ventas.sql.</p>';
} catch (Throwable $e) {
    echo '<h2>No se pudo conectar</h2>';
}
