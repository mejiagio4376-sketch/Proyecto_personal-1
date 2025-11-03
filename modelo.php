<?php
require_once '../BD/conexion.php';

function insertar($nombre, $tipo, $precio, $proveedor, $nit, $telefono, $email, $stock) {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("INSERT INTO productos (nom_prod, tipo_prod, precio_prod, proveedor, nit_prov, tel_prov, email_prov, stock_prod) VALUES (?,?,?,?,?,?,?,?)");
    
    $stmt->bind_param('ssdssssi', $nombre, $tipo, $precio, $proveedor, $nit, $telefono, $email, $stock);
    
    try {
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    } catch (mysqli_sql_exception $e) {
        $stmt->close();
        $conexion->close();
        return false;
    }
}

function listar() {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("SELECT * FROM productos ORDER BY id_prod DESC");
    $stmt->execute();
    $resultado = $stmt->get_result();
    $arreglo = [];
    while ($fila = $resultado->fetch_assoc()) {
        $arreglo[] = $fila;
    }
    $stmt->close();
    $conexion->close();
    return $arreglo;
}

function eliminar($id) {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id_prod=?");
    $stmt->bind_param('i', $id);
    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();
    return $resultado;
}

function actualizar($id, $nombre, $tipo, $precio, $proveedor, $nit, $telefono, $email, $stock) {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("UPDATE productos SET nom_prod=?, tipo_prod=?, precio_prod=?, proveedor=?, nit_prov=?, tel_prov=?, email_prov=?, stock_prod=? WHERE id_prod=?");
    $stmt->bind_param('ssdssssii', $nombre, $tipo, $precio, $proveedor, $nit, $telefono, $email, $stock, $id);
    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();
    return $resultado;
}

function listarId($id) {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id_prod=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $producto = $resultado->fetch_assoc();
    $stmt->close();
    $conexion->close();
    return $producto;
}
?>