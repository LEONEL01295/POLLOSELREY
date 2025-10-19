<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollos El Rey</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Pollos El Rey</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#menu">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="#promos">Promociones</a></li>
                    <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#ordenesModal">Mostrar órdenes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Inicio con carrusel -->
    <section id="inicio" class="inicio-section text-center text-white">
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="imagenes/rey.jpg" class="d-block w-100" alt="Pollo 1">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/coca.jpg" class="d-block w-100" alt="Pollo 2">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/empanizado.jpg" class="d-block w-100" alt="Pollo 3">
                </div>
            </div>
        </div>

        <div class="inicio-texto">
            <h1 class="display-4">
                <i class="bi bi-fire"></i> Bienvenido a Pollos El Rey <i class="bi bi-fire"></i>
            </h1>
            <p class="lead">El mejor pollo rostizado, jugoso y con el sabor que te encanta</p>
        </div>
    </section>

    <!-- Menú -->
    <section id="menu" class="bg-primary text-white py-5">
        <div class="container">
            <h2 class="text-center mb-4">
                <i class="bi bi-menu-up"></i> Menú de platillos
            </h2>
            <div class="row g-4">

                <!-- Pollo Entero -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/asado.jpg" class="card-img-top" alt="Pollo Entero">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pollo Entero</h5>
                            <p class="card-text">$180 - Con tortillas y salsas</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Pollo Entero">
                                <input type="hidden" name="precio" value="180">
                                <input type="hidden" name="imagen" value="asado.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Medio Pollo -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/barbecue.jpg" class="card-img-top" alt="Medio Pollo">
                        <div class="card-body text-center">
                            <h5 class="card-title">Medio Pollo</h5>
                            <p class="card-text">$95 - Ideal para compartir</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Medio Pollo">
                                <input type="hidden" name="precio" value="95">
                                <input type="hidden" name="imagen" value="barbecue.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Paquete Familiar -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/diabla.jpg" class="card-img-top" alt="Paquete Familiar">
                        <div class="card-body text-center">
                            <h5 class="card-title">Paquete Familiar</h5>
                            <p class="card-text">$350 - 2 pollos + guarniciones</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Paquete Familiar">
                                <input type="hidden" name="precio" value="350">
                                <input type="hidden" name="imagen" value="diabla.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Pollo Empanizado -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/empanizado.jpg" class="card-img-top" alt="Pollo Empanizado">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pollo Empanizado</h5>
                            <p class="card-text">$100 - Con salsa de tomate</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Pollo Empanizado">
                                <input type="hidden" name="precio" value="100">
                                <input type="hidden" name="imagen" value="empanizado.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Ensalada -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/ensalada.jpg" class="card-img-top" alt="Ensalada">
                        <div class="card-body text-center">
                            <h5 class="card-title">Ensalada</h5>
                            <p class="card-text">$80 - Ensalada con mahonesa</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Ensalada">
                                <input type="hidden" name="precio" value="80">
                                <input type="hidden" name="imagen" value="ensalada.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Espagueti -->
                <div class="col-md-4">
                    <div class="card">
                        <img src="./imagenes/espagueti.jpg" class="card-img-top" alt="Espagueti">
                        <div class="card-body text-center">
                            <h5 class="card-title">Espagueti</h5>
                            <p class="card-text">$80 - Espagueti con jamón y mahonesa</p>
                            <form action="procesar_orden.php" method="post">
                                <input type="hidden" name="nombre_platillo" value="Espagueti">
                                <input type="hidden" name="precio" value="80">
                                <input type="hidden" name="imagen" value="espagueti.jpg">
                                <button type="submit" class="btn btn-warning">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Promociones -->
    <section id="promos" class="bg-success text-white py-5">
        <div class="container text-center">
            <h2 class="mb-4">
                <i class="bi bi-megaphone-fill"></i> Promociones
            </h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card p-3">
                        <img src="imagenes/ofer.jpg" alt="Martes de 2x1">
                        <h5>Martes de 2x1</h5>
                        <p>¡Compra un pollo y llévate otro a mitad de precio!</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3">
                        <img src="imagenes/ofer.jpg" alt="Combo Familiar">
                        <h5>Combo Familiar</h5>
                        <p>2 pollos + refresco 2L por solo $380</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nosotros -->
    <section id="nosotros" class="bg-info text-dark py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2><i class="bi bi-person"></i> Sobre Nosotros</h2>
                    <p>En <b>Pollos El Rey</b> nos especializamos en dar el mejor sabor al pollo rostizado,
                        con más de 10 años sirviendo a nuestras familias y clientes de la región.</p>
                    <img src="imagenes/nosotros.jpg" alt="Nosotros" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="bg-danger text-white py-5">
        <div class="container text-center">
            <h2><i class="bi bi-geo-alt-fill"></i> Ubicación & Contacto</h2>
            <p>Calle Principal #123, Huetamo, Michoacán</p>
            <p><i class="bi bi-telephone"></i> Teléfono: 435-101-1977 | <i class="bi bi-whatsapp"></i> WhatsApp: 435-103-4480</p>
            <p><i class="bi bi-alarm"></i> Abierto de Lunes a Domingo, 10:00 am - 10:00 pm</p>

            <hr class="bg-white my-4">

            <!-- Mensajes -->
            <?php
            session_start();
            if (isset($_SESSION['mensaje'])) {
                echo '<div id="alerta-mensaje" class="alert alert-info text-center">'.$_SESSION['mensaje'].'</div>';
                unset($_SESSION['mensaje']);
            }

            if (isset($_GET['mensaje'])) {
                if ($_GET['mensaje'] == 'precio_actualizado') {
                    echo '<div id="alerta-mensaje" class="alert alert-success text-center">💰 Precio actualizado correctamente.</div>';
                } elseif ($_GET['mensaje'] == 'orden_eliminada') {
                    echo '<div id="alerta-mensaje" class="alert alert-danger text-center">🗑️ Orden eliminada correctamente.</div>';
                }
            }
            ?>

            <!-- Formulario de contacto -->
            <h3>Envíanos un mensaje</h3>
            <form action="enviar_correo.php" method="post" class="mx-auto" style="max-width: 500px;">
                <div class="mb-3">
                    <input type="email" name="correo" placeholder="Tu correo" required class="form-control">
                </div>
                <div class="mb-3">
                    <input type="text" name="asunto" placeholder="Asunto" required class="form-control">
                </div>
                <div class="mb-3">
                    <textarea name="mensaje" placeholder="Escribe tu mensaje" rows="5" required class="form-control"></textarea>
                </div>
                <button type="submit" name="enviar" class="btn btn-warning w-100">Enviar mensaje</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white text-center py-3">
        <p class="mb-0">© 2025 Pollos El Rey - Todos los derechos reservados</p>
        <p class="mb-0">Desarrollado por: Leonel Diaz Campuzano - Cesar Adrian Alejo Vega</p>
    </footer>

    <!-- Modal de Órdenes -->
    <div class="modal fade" id="ordenesModal" tabindex="-1" aria-labelledby="ordenesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ordenesModalLabel">Órdenes Realizadas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="ordenesModalBody">
                    <?php include 'mostrar_ordenes.php'; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Desaparece automáticamente el mensaje de confirmación
        window.addEventListener('DOMContentLoaded', () => {
            const alerta = document.getElementById('alerta-mensaje');
            if (alerta) {
                setTimeout(() => {
                    alerta.style.transition = 'opacity 1s';
                    alerta.style.opacity = '0';
                    setTimeout(() => alerta.remove(), 1000);
                }, 5000);
            }
        });
    </script>

</body>
</html>
