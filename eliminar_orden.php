<?php
// Mostrar errores (solo en desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {

    $id = intval($_POST["id"]); // asegurar que sea número entero

    // Sentencia preparada
    $stmt = $conexion->prepare("DELETE FROM ordenes WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirigir con mensaje de éxito
        header("Location: index.php?mensaje=orden_eliminada");
        exit();
    } else {
        echo "<p style='color:red;text-align:center;'>❌ Error al eliminar la orden: " . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
} else {
    echo "<p style='color:red;text-align:center;'>⚠️ No se recibió un ID válido.</p>";
}

$conexion->close();
?>
