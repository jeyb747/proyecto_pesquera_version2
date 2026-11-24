<?php
session_start();
require_once(__DIR__ . "/../../modelo/conexion.php");
require_once(__DIR__ . "/helpers_admin.php");

// 🔒 PROTEGER ACCESO (Solo Administradores)
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: /index.php");
    exit();
}

$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

switch ($accion) {
    
    // 🟦 1. CREAR COLUMNA DINÁMICA (ALTER TABLE ADD)
    case 'crear_columna':
        procesar_columna_dinamica($conexion, 'reservas', ['id', 'usuario_id', 'fecha', 'hora', 'personas', 'estado', 'nombre', 'telefono', 'observaciones']);
        break;

    case 'eliminar_columna':
        procesar_columna_dinamica($conexion, 'reservas', ['id', 'usuario_id', 'fecha', 'hora', 'personas', 'estado', 'nombre', 'telefono', 'observaciones']);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuario_id = filter_var($_POST['usuario_id'] ?? null, FILTER_VALIDATE_INT);
            $personas = filter_var($_POST['personas'] ?? null, FILTER_VALIDATE_INT);
            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';
            $estado = $_POST['estado'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            if ($usuario_id !== false && $personas !== false && is_string($fecha) && is_string($hora) && is_string($estado) && is_string($nombre) && is_string($telefono)) {
                $stmt = $conexion->prepare('INSERT INTO reservas (usuario_id, fecha, hora, personas, estado, nombre, telefono) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ississs', $usuario_id, $fecha, $hora, $personas, $estado, $nombre, $telefono);
                $stmt->execute();
            }
        }
        break;

    // ❌ 4. ELIMINAR REGISTRO DE RESERVA (FILA)
    case 'eliminar':
        eliminar_registro_por_id($conexion, 'reservas');
        break;

}

// 🔄 REGRESAR SIEMPRE A LA VISTA DE LA TABLA DE RESERVAS
header("Location: /paginas/admin/configuracion/config_reservas.php");
exit();
