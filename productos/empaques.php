<!DOCTYPE html>
<html lang="es">

<head>
    <?php include '../includes/header.php'; ?>
</head>

<body id="bg-container">
    <?php include('../includes/sidebar.php'); ?>
    <main class="bg-main">
        <section class="section-contacto" id="section-catalogo">
            <div id="infoBox">
                <div class="container text-center">
                    <div class="bg-titulos-productos row" style="margin-bottom: 50px;">
                        <h2 class="titulos-productos">SACOS</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/sacos-agricolas.png"
                                            alt="Agrícola">
                                    </div>
                                    <p class="descripcion" id="#">SACOS AGRÍCOLAS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(0)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/sacos-agricolas-2.png"
                                            alt="Industrial">
                                    </div>
                                    <p class="descripcion" id="#">SACOS CONVENCIONALES</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(1)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Sacos-de-fique.png"
                                            alt="Fibra natural">
                                    </div>
                                    <p class="descripcion" id="#">SACOS DE FIBRA NATURAL</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(2)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Big-Bag.png"
                                            alt="BIG BAG">
                                    </div>
                                    <p class="descripcion" id="#">BIG BAG</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(3)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Saco-Escombros.png"
                                            alt="BIG BAG">
                                    </div>
                                    <p class="descripcion" id="#">SACOS PARA MUROS DE CONTENCIÓN</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(4)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-titulos-productos row" style="margin: 50px 0 50px 0;">
                        <h2 class="titulos-productos">BOLSAS PLÁSTICAS</h2>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/bolsa-multiusos.png"
                                            alt="Láminas impresas">
                                    </div>
                                    <p class="descripcion" id="#">BOLSA MULTIUSOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(5)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="/img/productos/Bolsa-Biodegradable.jpg"
                                            alt="Bolsas biodegradables">
                                    </div>
                                    <p class="descripcion" id="#">BOLSAS BIODEGRADABLES</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(6)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="/img/productos/bolsa_platanos.png"
                                            alt="Bolsas biodegradables">
                                    </div>
                                    <p class="descripcion" id="#">BOLSAS PARA PLÁTANOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(7)">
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
                            <!-- CONTENEDOR DEL ITEM SELECCIONADO -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php include('../includes/footer.php') ?>
</body>

</html>