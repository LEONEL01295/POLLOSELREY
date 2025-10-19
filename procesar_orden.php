<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST["nombre_platillo"], $_POST["precio"], $_POST["imagen"])) {
        echo "<h3 style='color:red;text-align:center;'>⚠️ Faltan datos del pedido.</h3>";
        exit();
    }

    $nombre_platillo = mysqli_real_escape_string($conexion, $_POST["nombre_platillo"]);
    $precio = floatval($_POST["precio"]);
    $imagen = mysqli_real_escape_string($conexion, $_POST["imagen"]);

    // Datos por defecto
    $nombre_cliente = "Cliente Anónimo";
    $telefono = "Sin especificar";
    $cantidad = 1;

    // Guardar la orden
    $sql = "INSERT INTO ordenes (nombre_cliente, producto, precio, cantidad, telefono, imagen, fecha)
            VALUES ('$nombre_cliente', '$nombre_platillo', $precio, $cantidad, '$telefono', '$imagen', NOW())";

    if ($conexion->query($sql) === TRUE) {
        session_start();
        $_SESSION['mensaje'] = "✅ Tu pedido de '$nombre_platillo' ha sido guardado correctamente.";
        header("Location: index.php");
        exit();
    } else {
        echo "<h3 style='color:red;text-align:center;'>❌ Error al guardar la orden: " . $conexion->error . "</h3>";
    }

    $conexion->close();

} else {
    header("Location: index.php");
    exit();
}
?>
