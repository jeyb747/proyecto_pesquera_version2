<?php
/** Comparte la validación y ejecución de cambios en columnas configurables. */
function procesar_columna_dinamica(mysqli $conexion, string $tabla, array $columnasProtegidas): void
{
    $tablasPermitidas = ['pedidos', 'domicilios', 'productos', 'reservas', 'usuarios'];
    if (!in_array($tabla, $tablasPermitidas, true) || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return;
    }

    $nombre = $_POST['nombre_columna'] ?? '';
    if (!is_string($nombre) || !preg_match('/\A[a-zA-Z][a-zA-Z0-9_]{0,63}\z/D', $nombre)) {
        return;
    }

    $accion = $_GET['accion'] ?? '';
    if ($accion === 'crear_columna') {
        $tiposPermitidos = ['VARCHAR(255) DEFAULT NULL', 'TEXT DEFAULT NULL', 'INT DEFAULT 0', 'DECIMAL(10,2) DEFAULT 0.00', 'DATE DEFAULT NULL'];
        $tipo = $_POST['tipo_columna'] ?? '';
        if (is_string($tipo) && in_array($tipo, $tiposPermitidos, true)) {
            mysqli_query($conexion, "ALTER TABLE `$tabla` ADD COLUMN `$nombre` $tipo");
        }
        return;
    }

    if ($accion === 'eliminar_columna' && !in_array($nombre, $columnasProtegidas, true)) {
        mysqli_query($conexion, "ALTER TABLE `$tabla` DROP COLUMN `$nombre`");
    }
}

/** Elimina por clave primaria con una consulta preparada. */
function eliminar_registro_por_id(mysqli $conexion, string $tabla): void
{
    $tablasPermitidas = ['pedidos', 'domicilios', 'productos', 'reservas', 'usuarios'];
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($tabla, $tablasPermitidas, true) || $id === false || $id <= 0) {
        return;
    }

    $stmt = $conexion->prepare("DELETE FROM `$tabla` WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
