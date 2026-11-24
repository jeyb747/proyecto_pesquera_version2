<?php
session_start();
require_once(__DIR__ . "/../../modelo/conexion.php");
require_once(__DIR__ . "/helpers_admin.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: /index.php");
    exit();
}

$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

switch ($accion) {
    
    // 🟦 CREAR COLUMNA DINÁMICA
    case 'crear_columna':
        procesar_columna_dinamica($conexion, 'domicilios', ['id', 'pedido_id', 'id_pedido', 'direccion', 'telefono', 'estado', 'fecha']);
        break;

    case 'eliminar_columna':
        procesar_columna_dinamica($conexion, 'domicilios', ['id', 'pedido_id', 'id_pedido', 'direccion', 'telefono', 'estado', 'fecha']);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $direccion = $_POST['direccion'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $estado = $_POST['estado'] ?? '';
            $pedido_val = filter_var($_POST['pedido_id'] ?? null, FILTER_VALIDATE_INT);

            // Compatibilidad por si la tabla usa 'pedido_id' o 'id_pedido'
            $check_col = mysqli_query($conexion, "SHOW COLUMNS FROM domicilios LIKE 'pedido_id'");
            $usa_pedido_id = mysqli_num_rows($check_col) > 0;

            if ($pedido_val !== false && is_string($direccion) && is_string($telefono) && is_string($estado)) {
                $sql = $usa_pedido_id
                    ? 'INSERT INTO domicilios (pedido_id, direccion, telefono, estado) VALUES (?, ?, ?, ?)'
                    : 'INSERT INTO domicilios (id_pedido, direccion, telefono, estado) VALUES (?, ?, ?, ?)';
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('isss', $pedido_val, $direccion, $telefono, $estado);
                $stmt->execute();
            }
        }
        break;

    // ❌ ELIMINAR REGISTRO (FILA)
    case 'eliminar':
        eliminar_registro_por_id($conexion, 'domicilios');
        break;

}

header("Location: /paginas/admin/configuracion/config_domicilios.php");
exit();
