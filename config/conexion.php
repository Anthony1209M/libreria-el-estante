<?php
/**
 * Conexión a la base de datos usando PDO
 * Proyecto: Portal Librería Online
 */

// ---- Datos de conexión ----
$host    = 'sql211.infinityfree.com';
$puerto  = '3306';
$bd      = 'if0_42596453_dblibreria';
$usuario = 'if0_42596453';
$clave   = 'R02Rqa54KMaYOE';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$puerto;dbname=$bd;charset=$charset";

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $clave, $opciones);
} catch (PDOException $e) {
    die('Error de conexión a la base de datos: ' . $e->getMessage());
}
