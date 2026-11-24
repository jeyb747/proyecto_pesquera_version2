<?php
session_start();
require_once(__DIR__ . "/../../modelo/conexion.php");
require_once(__DIR__ . "/helpers_admin.php");

// 🔒 CONTROL DE SEGURIDAD
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: /index.php");
    exit();
}

$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

switch ($accion) {
    
    // 🟦 CREAR COLUMNA FÍSICA DINÁMICA
    case 'crear_columna':
        procesar_columna_dinamica($conexion, 'productos', ['id', 'nombre', 'descripcion', 'precio', 'stock', 'estado', 'imagen', 'fecha_creacion']);
        break;

    case 'eliminar_columna':
        procesar_columna_dinamica($conexion, 'productos', ['id', 'nombre', 'descripcion', 'precio', 'stock', 'estado', 'imagen', 'fecha_creacion']);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $precio = filter_var($_POST['precio'] ?? null, FILTER_VALIDATE_FLOAT);
            $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
            $estado = filter_var($_POST['estado'] ?? null, FILTER_VALIDATE_INT);
            if (is_string($nombre) && is_string($descripcion) && $precio !== false && $stock !== false && $estado !== false) {
                $stmt = $conexion->prepare('INSERT INTO productos (nombre, descripcion, precio, stock, estado) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('ssdii', $nombre, $descripcion, $precio, $stock, $estado);
                $stmt->execute();
            }
        }
        break;

    // ❌ ELIMINAR FILA DE PRODUCTO
    case 'eliminar':
        eliminar_registro_por_id($conexion, 'productos');
        break;

}

// 🔄 REGRESO CON MEDIDAS VISUALES CORRECTAS
header("Location: /paginas/admin/configuracion/config_productos.php");
exit();
