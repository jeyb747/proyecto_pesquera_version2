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
    case 'crear_columna':
        procesar_columna_dinamica($conexion, 'usuarios', ['id', 'nombre', 'correo', 'password', 'id_rol']);
        break;

    case 'eliminar_columna':
        procesar_columna_dinamica($conexion, 'usuarios', ['id', 'nombre', 'correo', 'password', 'id_rol']);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['correo'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $estado = filter_var($_POST['estado'] ?? null, FILTER_VALIDATE_INT);
            $id_rol = filter_var($_POST['id_rol'] ?? null, FILTER_VALIDATE_INT);
            $plain_password = $_POST['password'] ?? '';
            if (is_string($nombre) && is_string($correo) && is_string($telefono) && $estado !== false && $id_rol !== false && is_string($plain_password)) {
                $password = password_hash($plain_password, PASSWORD_BCRYPT);
                $stmt = $conexion->prepare('INSERT INTO usuarios (nombre, correo, telefono, password, estado, id_rol) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ssssii', $nombre, $correo, $telefono, $password, $estado, $id_rol);
                $stmt->execute();
            }
        }
        break;

    case 'eliminar':
        eliminar_registro_por_id($conexion, 'usuarios');
        break;

}

header("Location: /paginas/admin/configuracion/config_usuarios.php");
exit();
