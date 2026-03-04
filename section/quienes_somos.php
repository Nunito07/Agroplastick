<!DOCTYPE html>
<html lang="es">

<head>
    <?php include '../includes/header.php'; ?>
</head>

<body>
    <?php include '../includes/sidebar.php'; ?>
    <div class="container-fluid" id="container-bg-qs">
        <div class="container-fluid" id="container-qs">
            <p class="d-inline-flex gap-1">
                <a class="btn btn-primary" data-bs-toggle="collapse" href="#card-1" role="button"
                    aria-expanded="false" aria-controls="card-1">Misión</a>
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                    data-bs-target="#card-2" aria-expanded="false"
                    aria-controls="card-2">Visión</button>
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                    data-bs-target="#card-3" aria-expanded="false"
                    aria-controls="card-3">Valores</button>
                <button class="btn btn-primary" id="toggle-button" type="button" data-bs-toggle="collapse" data-bs-target=".multi-collapse"
                    aria-expanded="false"
                    aria-controls="card-1 card-2 card-3">Mostrar</button>
            </p>
            <div class="row">
                <div class="col-md-4">
                    <div class="collapse multi-collapse" id="card-1">
                        <div class="card" style="width: 20rem; height: 20rem; font-size: 1.3em;">
                            <div class="card-body">
                                <p class="card-text">
                                    Proveer soluciones de empaques, amarres y protección de alta calidad que optimicen los procesos
                                    y resultados de la agroindustria.
                                    Nos enfocamos en satisfacer las necesidades de nuestros clientes, apoyándonos en el crecimiento
                                    y desarrollo sostenible, mediante productos innovadores, eficientes y con el respaldo de un
                                    equipo comprometido.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="collapse multi-collapse" id="card-2">
                        <div class="card" style="width: 20rem; height: 20rem; font-size: 1.3em;">
                            <div class="card-body">
                                <p class="card-text">
                                    Ser lideres en la comercialización de empaques, amarres y protección para la agroindustria a nivel
                                    nacional, reconocidos por nuestra calidad, innovación y compromiso con la sustentabilidad.
                                    Nos proponemos ser el aliado clave para nuestros clientes, facilitando soluciones que contribuyan
                                    a la productividad y sostenibilidad del sector agroindustrial.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="collapse multi-collapse" id="card-3">
                        <div class="card" style="width: 20rem; height: 20rem; font-size: 1.3em;">
                            <div class="card-body">
                                <p class="card-text">
                                    <b>Compromiso con el cliente:</b> Nos dedicamos a entender y satisfacer las necesidades de nuestros
                                    clientes, brindando soluciones y atención personalizada y de calidad.<br>
                                    <b>Innovación:</b> Apostamos por el desarrollo y la implementación de productos plásticos
                                    innovadores que respondan a las demandas actuales y futuras del mercado agroindustrial.<br>
                                    <b>Sustentabilidad:</b> Nos comprometemos con practicas responsables y el desarrollo de productos
                                    que minimicen el impacto ambiental, contribuyendo al equilibrio entre productividad y
                                    sostenibilidad.<br>
                                    <b>Calidad:</b> Buscamos la excelencia entre nuestros productos y servicios, garantizando un alto
                                    rendimiento en las soluciones que ofrecemos a nuestros clientes.<br>
                                    <b>Trabajo en equipo:</b> Valoramos y promovemos el trabajo colaborativo, tanto internamente como
                                    con nuestros socios y clientes, para alcanzar objetivos comunes y beneficios compartidos.<br>
                                    <b>Integridad:</b> Actuamos con ética y transparencia en todas nuestras operaciones y relaciones,
                                    construyendo confianza y respeto a largo plazo.<br>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
    <script src="../js/script_qs.js"></script>
</body>

</html>