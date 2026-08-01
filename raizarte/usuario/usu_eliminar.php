<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    header("Location: IndexProyecto.php");
    exit();
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id > 0) {
    $stmt = $conn->prepare("UPDATE usuarios SET ESTADO = 0 WHERE ID = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: cliente_consulta.php?msg=eliminado");
    } else {
        header("Location: cliente_consulta.php?msg=error");
    }
    $stmt->close();
} else {
    header("Location: cliente_consulta.php");
}
exit();
?>