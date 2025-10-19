<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar datos recibidos
    if (isset($_POST["id"], $_POST["nuevo_precio"])) {
        $id = intval($_POST["id"]);
        $nuevo_precio = floatval($_POST["nuevo_precio"]);

        // Usar sentencia preparada para mayor seguridad
        $stmt = $conexion->prepare("UPDATE ordenes SET precio = ? WHERE id = ?");
        $stmt->bind_param("di", $nuevo_precio, $id);

        if ($stmt->execute()) {
            header("Location: index.php?mensaje=orden_modificada");
            exit();
        } else {
            echo "<p style='color:red;text-align:center;'>❌ Error al modificar la orden: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;text-align:center;'>⚠️ Faltan datos en la solicitud.</p>";
    }
}

$conexion->close();
?>
