
<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <title>Área de Cliente | Gimnasio</title>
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
</head>

<body style="background-color: rgb(253, 235, 235);">
    <header>
        <!-- Barra de navegación específica para la vista de cliente -->
        <?php include '../nav/header3.php'; ?>
    </header>

    <main class="container py-5">
        <!-- Encabezado de bienvenida del cliente -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between bg-white p-4 rounded-4 shadow-sm mb-4 gap-3">
            <div>
                <span class="badge bg-primary mb-2">Área de Socio</span>
                <h1 class="h3 fw-bold mb-1">Bienvenido/a a tu panel de cliente</h1>
                <p class="text-muted mb-0">Consulta tu plan activo, tus clases y la información de tu cuenta en el gimnasio.</p>
            </div>
            <a href="../../clase1.html" class="btn btn-outline-primary">
                <i class="bi bi-house-door"></i> Ver página del club
            </a>
        </div>

        <!-- Tarjetas principales del área de cliente -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <!-- Tarjeta 1: Membresía y estado -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-card-checklist text-primary me-1"></i> Mi Membresía
                        </h5>
                        <p class="card-text text-muted small">
                            Revisa el estado de tu cuota, modalidad de acceso y vigencia de tu suscripción.
                        </p>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-1"><strong>Estado:</strong> Activa</li>
                            <li class="mb-1"><strong>Modalidad:</strong> Acceso general y clases</li>
                            <li><strong>Centro:</strong> Sede principal</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Clases y entrenamiento -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-calendar2-check text-primary me-1"></i> Mis Clases y Rutina
                        </h5>
                        <p class="card-text text-muted small">
                            Organiza tus sesiones semanales y mantén el seguimiento de tu entrenamiento.
                        </p>
                        <p class="small text-secondary mb-0">
                            Aquí podrás mostrar las clases reservadas o la rutina asignada desde base de datos.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3: Perfil y asistencia -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-person-lines-fill text-primary me-1"></i> Datos y Contacto
                        </h5>
                        <p class="card-text text-muted small">
                            ¿Necesitas cambiar de horario, resolver una duda o revisar un recibo?
                        </p>
                        <a href="../../clase1.html#pie-gimnasio" class="btn btn-primary btn-sm">
                            Ir a contacto y acceso
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top py-3 mt-5">
        <div class="container text-center text-muted small">
            Área de Cliente — Proyecto Gimnasio
        </div>
    </footer>

    <!-- Bootstrap JavaScript Bundle (incluye Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>
</body>
</html>