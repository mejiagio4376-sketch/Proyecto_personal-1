<?php
require_once '../Modelo/modelo.php';

// Registrar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['accion']) && $_GET['accion'] === 'registrar') {
    header('Content-Type: application/json');
    
    $campos = ['nombre', 'tipo', 'precio', 'proveedor', 'nit', 'telefono', 'email', 'stock'];
    foreach ($campos as $campo) {
        if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
            echo json_encode(['estado' => 'error', 'mensaje' => "Falta el campo: $campo"]);
            exit;
        }
    }
    
    // Validaciones
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El email no es válido']);
        exit;
    }
    
    if (!is_numeric($_POST['precio']) || $_POST['precio'] < 0) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El precio debe ser un número positivo']);
        exit;
    }
    
    if (!is_numeric($_POST['stock']) || $_POST['stock'] < 0) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El stock debe ser un número entero positivo']);
        exit;
    }
    
    $resultado = insertar(
        $_POST['nombre'],
        $_POST['tipo'],
        $_POST['precio'],
        $_POST['proveedor'],
        $_POST['nit'],
        $_POST['telefono'],
        $_POST['email'],
        $_POST['stock']
    );
    
    if ($resultado === true) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Producto registrado exitosamente']);
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar el producto']);
    }
    exit;
}

// Eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_eliminar'])) {
    header('Content-Type: application/json');
    $id = $_POST['id_eliminar'];
    $resultado = eliminar($id);
    $mensaje = $resultado ? "Producto eliminado exitosamente" : "Error al eliminar el producto";
    echo json_encode(['estado' => $resultado ? 'ok' : 'error', 'mensaje' => $mensaje]);
    exit;
}

// Actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['accion']) && $_GET['accion'] === 'actualizar') {
    header('Content-Type: application/json');
    
    $campos = ['id', 'nombre', 'tipo', 'precio', 'proveedor', 'nit', 'telefono', 'email', 'stock'];
    foreach ($campos as $campo) {
        if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
            echo json_encode(['estado' => 'error', 'mensaje' => "Falta el campo: $campo"]);
            exit;
        }
    }
    
    // Validaciones
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El email no es válido']);
        exit;
    }
    
    if (!is_numeric($_POST['precio']) || $_POST['precio'] < 0) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El precio debe ser un número positivo']);
        exit;
    }
    
    if (!is_numeric($_POST['stock']) || $_POST['stock'] < 0) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'El stock debe ser un número entero positivo']);
        exit;
    }
    
    $resultado = actualizar(
        $_POST['id'],
        $_POST['nombre'],
        $_POST['tipo'],
        $_POST['precio'],
        $_POST['proveedor'],
        $_POST['nit'],
        $_POST['telefono'],
        $_POST['email'],
        $_POST['stock']
    );
    
    $mensaje = $resultado ? "Producto actualizado exitosamente" : "Error al actualizar el producto";
    echo json_encode(['estado' => $resultado ? 'ok' : 'error', 'mensaje' => $mensaje]);
    exit;
}

// Obtener producto por ID (para editar)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] === 'obtener' && isset($_GET['id'])) {
    header('Content-Type: application/json');
    $producto = listarId($_GET['id']);
    if ($producto) {
        echo json_encode(['estado' => 'ok', 'producto' => $producto]);
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Producto no encontrado']);
    }
    exit;
}

// Listar todos los productos
$datos = listar();
require_once '../Vista/productos.php';