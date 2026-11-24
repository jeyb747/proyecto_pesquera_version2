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
        procesar_columna_dinamica($conexion, 'pedidos', ['id', 'id_usuario', 'usuario_id', 'fecha', 'total', 'estado', 'id_sesion_pago']);
        break;

    case 'eliminar_columna':
        procesar_columna_dinamica($conexion, 'pedidos', ['id', 'id_usuario', 'usuario_id', 'fecha', 'total', 'estado', 'id_sesion_pago']);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Evaluamos si tu base usa 'usuario_id' o 'id_usuario' por compatibilidad estándar
            $usuario_id = filter_var($_POST['usuario_id'] ?? null, FILTER_VALIDATE_INT);
            $total = filter_var($_POST['total'] ?? null, FILTER_VALIDATE_FLOAT);
            $estado = $_POST['estado'] ?? '';
            $fecha      = date('Y-m-d H:i:s');

            // Intenta detectar dinámicamente cuál campo llave foránea existe
            $check_col = mysqli_query($conexion, "SHOW COLUMNS FROM pedidos LIKE 'usuario_id'");
            $usa_usuario_id = mysqli_num_rows($check_col) > 0;

            if ($usuario_id !== false && $total !== false && is_string($estado)) {
                $sql = $usa_usuario_id
                    ? 'INSERT INTO pedidos (usuario_id, total, estado, fecha) VALUES (?, ?, ?, ?)'
                    : 'INSERT INTO pedidos (id_usuario, total, estado, fecha) VALUES (?, ?, ?, ?)';
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('idss', $usuario_id, $total, $estado, $fecha);
                $stmt->execute();
            }
        }
        break;

    // ❌ ELIMINAR REGISTRO (FILA)
    case 'eliminar':
        eliminar_registro_por_id($conexion, 'pedidos');
        break;

}

header("Location: /paginas/admin/configuracion/config_pedidos.php");
exit();
