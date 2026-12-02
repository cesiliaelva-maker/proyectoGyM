
<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <title>Panel de Administración | Gimnasio</title>
    <!-- Codificación y diseño adaptable a móviles -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Estilos propios de administración -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: rgb(253, 235, 235);">
    <header>
        <!-- Barra de navegación compartida de la aplicación -->
        <?php include '../nav/header1.php'; ?>
    </header>

    <main class="container py-5">
        <!-- Encabezado principal del panel -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between bg-white p-4 rounded-4 shadow-sm mb-4 gap-3">
            <div class="d-flex align-items-center gap-3">
                <img
                    src="img/logogim.jpg"
                    alt="Logo del gimnasio"
                    class="rounded-3 object-fit-cover"
                    style="width: 72px; height: 72px;"
                >
                <div>
                    <h1 class="h3 fw-bold mb-1">Panel de Administración</h1>
                    <p class="text-muted mb-0">Gestión operativa, facturación, reportes y control del centro.</p>
                </div>
            </div>
            <a href="facturacin.php" class="btn btn-primary">
                <i class="bi bi-receipt"></i> Ir a Facturación
            </a>
        </div>

        <!-- Accesos directos principales -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <!-- Acceso 1: Facturación y recibos -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 text-center p-3">
                    <img
                        src="img/factu.png"
                        class="card-img-top mx-auto"
                        alt="Facturación"
                        style="width: 90px; height: 90px; object-fit: contain;"
                    >
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold">Facturas</h5>
                            <p class="card-text text-muted small">
                                Emisión y consulta de facturas y documentos de cobro.
                            </p>
                        </div>
                        <a href="facturacin.php" class="btn btn-primary btn-sm mt-3">Abrir módulo</a>
                    </div>
                </div>
            </div>

            <!-- Acceso 2: Recibos -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 text-center p-3">
                    <img
                        src="img/recib.png"
                        class="card-img-top mx-auto"
                        alt="Recibos"
                        style="width: 90px; height: 90px; object-fit: contain;"
                    >
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold">Recibos</h5>
                            <p class="card-text text-muted small">
                                Generación e impresión rápida de recibos para socios y clientes.
                            </p>
                        </div>
                        <a href="facturacin.php" class="btn btn-primary btn-sm mt-3">Crear recibo</a>
                    </div>
                </div>
            </div>

            <!-- Acceso 3: Reportes -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 text-center p-3">
                    <img
                        src="img/repor.png"
                        class="card-img-top mx-auto"
                        alt="Reportes"
                        style="width: 90px; height: 90px; object-fit: contain;"
                    >
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold">Reportes</h5>
                            <p class="card-text text-muted small">
                                Resumen de actividad y seguimiento administrativo del gimnasio.
                            </p>
                        </div>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-3">Ver reportes</a>
                    </div>
                </div>
            </div>

            <!-- Acceso 4: Registros y respaldo -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 text-center p-3">
                    <img
                        src="img/guard.png"
                        class="card-img-top mx-auto"
                        alt="Guardar registros"
                        style="width: 90px; height: 90px; object-fit: contain;"
                    >
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold">Registros</h5>
                            <p class="card-text text-muted small">
                                Organización y control de datos guardados en el sistema.
                            </p>
                        </div>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-3">Gestionar</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top py-3 mt-4">
        <div class="container text-center text-muted small">
            Panel de Administración — Proyecto Gimnasio
        </div>
    </footer>

    <!-- Script propio de administración -->
    <script src="js/js.js"></script>
    <!-- Bootstrap JavaScript Bundle (incluye Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>
</body>
</html>