<?php

require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        $conn->set_charset(DB_CHARSET);
        $conn->query("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->query("SET time_zone = '" . $conn->real_escape_string(APP_TIMEZONE) . "'");
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        if (APP_ENV === 'development') {
            throw new RuntimeException('Error de conexión a MySQL: ' . $e->getMessage(), 0, $e);
        }
        throw new RuntimeException('No se pudo conectar a la base de datos.', 0, $e);
    }

    return $conn;
}

function db_prepare(string $sql): mysqli_stmt
{
    $stmt = db()->prepare($sql);
    if ($stmt === false) {
        throw new RuntimeException('Error al preparar la consulta.');
    }
    return $stmt;
}

function db_transaction(callable $fn)
{
    $conn = db();
    $conn->begin_transaction();
    try {
        $result = $fn($conn);
        $conn->commit();
        return $result;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}
