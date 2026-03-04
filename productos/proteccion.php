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
                        <h2 class="titulos-productos">TELAS</h2>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/tela_cerramiento.png"
                                            alt="TELA CERRAMIENTO">
                                    </div>
                                    <p class="descripcion" id="#">TELAS PARA CERRAMIENTO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(16)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/tela-cerratex-vision.jpg"
                                            alt="TELA CERRATEX VISIÓN">
                                    </div>
                                    <p class="descripcion" id="#">TELAS CERRATEX VISIÓN</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(17)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/tela-laminada.png"
                                            alt="TELA LAMINADA">
                                    </div>
                                    <p class="descripcion" id="#">TELAS LAMINADA</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(18)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/tela-polisombra.jpg"
                                            alt="TELA POLISOMBRA">
                                    </div>
                                    <p class="descripcion" id="#">TELAS POLISOMBRA</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(19)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Tela-Cubre-suelos.png"
                                            alt="TELA CUBRE SUELO">
                                    </div>
                                    <p class="descripcion" id="#">TELAS CUBRE SUELOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(20)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/tela_transparente.png"
                                            alt="TELA CUBRE SUELO">
                                    </div>
                                    <p class="descripcion" id="#">TELA TRANSPARENTE PARA SECADEROS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(31)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-titulos-productos row" style="margin: 50px 0 50px 0;">
                        <h2 class="titulos-productos">PLÁSTICOS</h2>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/plastico-invernadero.jpg"
                                            alt="PLASTICO INVERNADERO">
                                    </div>
                                    <p class="descripcion" id="#">PLÁSTICO PARA INVERNADERO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(21)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/plastico-negro.jpg"
                                            alt="PLÁSTICO NEGRO">
                                    </div>
                                    <p class="descripcion" id="#">PLÁSTICO NEGRO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(22)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/plastico_mulch.png"
                                            alt="PLÁSTICO NEGRO">
                                    </div>
                                    <p class="descripcion" id="#">PLÁSTICO MULCH</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(29)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/plastico_strech.png"
                                            alt="PLASTICO INVERNADERO">
                                    </div>
                                    <p class="descripcion" id="#">PLÁSTICO STRECH</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(30)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-titulos-productos row" style="margin: 50px 0 50px 0;">
                        <h2 class="titulos-productos">MALLAS</h2>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/malla-diamante-cafetera.jpg"
                                            alt="MALLA DIAMANTE O CAFETERA">
                                    </div>
                                    <p class="descripcion" id="#">MALLAS DIAMANTE O CAFETERA</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(23)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/malla_gallinero.png"
                                            alt="MALLA GALLINERO">
                                    </div>
                                    <p class="descripcion" id="#">MALLAS PARA GALLINEROS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(24)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/malla-senalizacion.jpg"
                                            alt="MALLA DE SEÑALIZACIÓN">
                                    </div>
                                    <p class="descripcion" id="#">MALLAS DE SEÑALIZACIÓN</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(25)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/malla-cuadrada-mp.jpg"
                                            alt="MALLA MULTIPROPOSITO">
                                    </div>
                                    <p class="descripcion" id="#">MALLAS MULTIPROPOSITO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(26)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/Malla-Antiinsectos.png"
                                            alt="MALLA ANTITRIPS">
                                    </div>
                                    <p class="descripcion" id="#">MALLAS ANTINSECTOS</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(27)">
                                        Descripción
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="margin-top: 30px;">
                            <div class="fila">
                                <div class="item" id="producto1">
                                    <div class="contenedor-foto">
                                        <img id="imagenItem" src="../../img/productos/malla-espanola.png"
                                            alt="MALLA ANTITRIPS">
                                    </div>
                                    <p class="descripcion" id="#">MALLA ESPAÑOLA<br>Malla para llenado de frutas</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#seleccion" id="btn-description" onclick="cargar(28)">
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