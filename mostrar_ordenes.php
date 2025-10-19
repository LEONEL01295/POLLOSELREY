<?php 
include 'conexion.php';

// Consulta actualizada con los nombres de columna correctos
$sql = "SELECT id, producto, precio, fecha, imagen 
        FROM ordenes 
        ORDER BY fecha DESC";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    echo "<ul class='list-group'>";
    
    while ($fila = $resultado->fetch_assoc()) {
        echo "<li class='list-group-item text-center'>";
        echo "<div class='d-flex flex-column align-items-center'>";

        // Mostrar la imagen desde la carpeta 'imagenes/'
        $ruta_imagen = 'imagenes/' . htmlspecialchars($fila["imagen"]);
        if (!empty($fila["imagen"]) && file_exists($ruta_imagen)) {
            echo "<img src='" . $ruta_imagen . "' alt='" . htmlspecialchars($fila["producto"]) . "' 
                   style='width:400px; height:300px; object-fit:cover; margin-bottom:10px; border-radius:10px;'>";
        } else {
            echo "<div style='width:300px; height:200px; display:flex; align-items:center; justify-content:center; 
                        background:#ccc; color:#555; margin-bottom:10px; border-radius:10px;'>
                    Sin imagen
                  </div>";
        }

        // Mostrar el nombre, precio y fecha
        echo "<div style='width:100%; margin-top:5px; font-size:16px;'>";
        echo "<strong>" . htmlspecialchars($fila["producto"]) . "</strong> - 💰 $" . htmlspecialchars($fila["precio"]) . 
             " <br> 📅 " . htmlspecialchars($fila["fecha"]);
        echo "</div>";

        // Botones centrados
        echo "<div class='mt-3 d-flex justify-content-center gap-2 align-items-center'>";

        // Botón Eliminar
        echo "<form action='eliminar_orden.php' method='post' class='d-inline'>";
        echo "<input type='hidden' name='id' value='" . htmlspecialchars($fila["id"]) . "'>";
        echo "<button type='submit' class='btn btn-danger btn-sm'>Eliminar</button>";
        echo "</form>";

        // Botón Modificar precio
        echo "<form action='modificar_orden.php' method='post' class='d-inline d-flex align-items-center gap-1'>";
        echo "<input type='hidden' name='id' value='" . htmlspecialchars($fila["id"]) . "'>";
        echo "<input type='number' name='nuevo_precio' value='" . htmlspecialchars($fila["precio"]) . "' 
                    class='form-control form-control-sm w-auto' step='0.01'>";
        echo "<button type='submit' class='btn btn-primary btn-sm'>Modificar</button>";
        echo "</form>";

        echo "</div>"; // botones
        echo "</div>"; // contenedor principal
        echo "</li>";
    }

    echo "</ul>";
} else {
    echo "<p class='text-center'>No hay órdenes realizadas.</p>";
}

$conexion->close();
?>
