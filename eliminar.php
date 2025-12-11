<?php
session_start();
require_once "includes/functions.php";
$conn = conectarBaseDatos();

// Validar que llega un ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php?msg=ID inválido");
    exit();
}

$id = intval($_GET["id"]);

// Preparar y ejecutar la eliminación
$stmt = $conn->prepare("DELETE FROM contacto WHERE contacto_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Redirigir con mensaje
$_SESSION['msg'] = "Contacto eliminado";
header("Location: index.php");
exit();
