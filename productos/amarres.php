<!DOCTYPE html>
<html lang="es">

<head>
    <?php include '../includes/header.php'; ?>
</head>

<body id="bg-container">
    <?php include('../includes/sidebar.php'); ?> <!-- Aquí se incluye el header -->
    <main class="bg-main">
        <section class="section-contacto" id="section-catalogo">
            <div id="infoBox">
                <div class="container text-center">
                    <div class="bg-titulos-productos row" style="margin-bottom: 50px;">
                        <h2 class="titulos-productos">SOGAS</h2>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/soga-golden.jpg"
                                            alt="Soga golden">
                                    </div>
                                    <p class="descripcion" id="nombreProducto">SOGA GOLDEN</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(8)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto2">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/soga-recuperada.jpg"
                                            alt="Soga recuperada">
                                    </div>
                                    <p class="descripcion" id="#">SOGA RECUPERADA</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(9)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto3">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/soga-multifilamento.jpg"
                                            alt="SOGA MULTIFILAMENTO">
                                    </div>
                                    <p class="descripcion" id="#">SOGA MULTIFILAMENTO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(10)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto4">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/soga-pisadora-azul.jpg"
                                            alt="SOGA PISADORA AZUL">
                                    </div>
                                    <p class="descripcion" id="#">SOGA PISADORA AZUL</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(11)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-titulos-productos row" style="margin: 50px 0 50px 0;">
                        <h2 class="titulos-productos">HILOS</h2>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto5">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/hilos-tutoreo.png"
                                            alt="TUTOREO DE CULTIVOS">
                                    </div>
                                    <p class="descripcion" id="#">HILOS PARA TUTOREO DE CULTIVOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(12)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto5">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/hilos.png"
                                            alt="AMARRES EN GENERAL">
                                    </div>
                                    <p class="descripcion" id="#">HILOS PARA AMARRES EN GENERAL</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(13)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto5">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="/img/productos/hilos-cerramiento.png"
                                            alt="POLIESTER">
                                    </div>
                                    <p class="descripcion" id="#">HILOS PARA CERRAMIENTO DE SACOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(14)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-titulos-productos row" style="margin: 50px 0 50px 0;">
                        <h2 class="titulos-productos">ZUNCHO PLÁSTICO</h2>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto5">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Zuncho.png"
                                            alt="ZUNCHO PLÁSTICO">
                                    </div>
                                    <p class="descripcion" id="#">ZUNCHO PLÁSTICO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(15)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal" tabindex="-1" id="seleccion">
                <div class="modal-dialog">
                    <div class="modal-content text-center">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="itemDetail">
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php include ('../includes/footer.php')?>
</body>

</html>