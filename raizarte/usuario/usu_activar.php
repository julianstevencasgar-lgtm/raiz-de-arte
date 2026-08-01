<?php
session_start();
include("../conexion.php");

echo "<h2>Debug - Activando Usuario</h2>";

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    die("Error: No tienes permiso de administrador.");
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

echo "ID recibido: " . $id . "<br>";

if ($id <= 0) {
    die("Error: ID no válido.");
}

// Verificar estado actual
$check = $conn->prepare("SELECT ESTADO FROM usuarios WHERE ID = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();
$user = $result->fetch_assoc();

echo "Estado actual: " . ($user ? $user['ESTADO'] : 'Usuario no encontrado') . "<br>";

if (!$user) {
    die("Error: Usuario no encontrado.");
}

// Actualizar a Activo (1)
$stmt = $conn->prepare("UPDATE usuarios SET ESTADO = 1 WHERE ID = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<h3 style='color:green;'>✅ Usuario activado correctamente (ESTADO = 1)</h3>";
    echo "<p>Redirigiendo en 2 segundos...</p>";
    header("refresh:2; url=cliente_consulta.php?msg=activado");
} else {
    echo "<h3 style='color:red;'>❌ Error al actualizar</h3>";
    echo "Error MySQL: " . $conn->error;
}

$stmt->close();
$check->close();
?>