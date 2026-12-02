
<?php include '../nav/header1.php'; ?>
<!-- Script propio de la sección de administración (contiene la función factura(), etc.) -->
<script src="js/js.js"></script>

<div class="container-fluid py-4" style="background-color: rgb(253, 235, 235); min-height: 100vh;">
    <div class="container">
        <h1 class="h3 fw-bold text-center mb-4">Gestión de Facturación y Recibos</h1>

        <!-- Primera fila: Crear Facturas y Crear Recibo -->
        <div class="row row-cols-1 row-cols-md-2 justify-content-center g-4 mb-4">
            <div class="col d-flex justify-content-center">
                <div class="card shadow-sm text-center p-3" style="width: 18rem;">
                    <img
                        src="img/factu.png"
                        class="card-img-top mx-auto"
                        alt="Crear facturas"
                        style="width: 50%; object-fit: contain;"
                    >
                    <div class="card-body">
                        <button
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalId2"
                        >
                            Crear Facturas
                        </button>
                    </div>
                </div>
            </div>

            <div class="col d-flex justify-content-center">
                <div class="card shadow-sm text-center p-3" style="width: 18rem;">
                    <img
                        src="img/recib.png"
                        class="card-img-top mx-auto"
                        alt="Crear recibo"
                        style="width: 50%; object-fit: contain;"
                    >
                    <div class="card-body">
                        <button
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalId"
                        >
                            Crear Recibo
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Segunda fila: Reporte y Guardar -->
        <div class="row row-cols-1 row-cols-md-2 justify-content-center g-4">
            <div class="col d-flex justify-content-center">
                <div class="card shadow-sm text-center p-3" style="width: 18rem;">
                    <img
                        src="img/repor.png"
                        class="card-img-top mx-auto"
                        alt="Reporte"
                        style="width: 50%; object-fit: contain;"
                    >
                    <div class="card-body">
                        <a href="#" class="btn btn-primary">Reporte</a>
                    </div>
                </div>
            </div>

            <div class="col d-flex justify-content-center">
                <div class="card shadow-sm text-center p-3" style="width: 18rem;">
                    <img
                        src="img/guard.png"
                        class="card-img-top mx-auto"
                        alt="Guardar"
                        style="width: 50%; object-fit: contain;"
                    >
                    <div class="card-body">
                        <a href="#" class="btn btn-primary">Guardar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== Modal 1: Crear Recibo ========== -->
<div
    class="modal fade"
    id="modalId"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    role="dialog"
    aria-labelledby="modalTitleRecibo"
    aria-hidden="true"
>
    <div
        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl"
        role="document"
    >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2" id="modalTitleRecibo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-file-earmark-ruled" viewBox="0 0 16 16">
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V9H3V2a1 1 0 0 1 1-1h5.5zM3 12v-2h2v2zm0 1h2v2H4a1 1 0 0 1-1-1zm3 2v-2h7v1a1 1 0 0 1-1 1zm7-3H6v-2h7z"/>
                    </svg>
                    <span>Facturación y Recibo</span>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>
            </div>

            <div class="modal-body">
                <!-- Cabecera del recibo: número y fecha -->
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <h4 class="card-title text-primary mb-0">
                                RECIBO N.º: <span id="demo"></span>
                            </h4>
                            <input
                                type="date"
                                class="form-control"
                                id="fechaRecibo"
                                name="fecha_recibo"
                                style="width: 200px;"
                            />
                        </div>
                    </div>
                </div>

                <!-- Cuerpo del recibo: datos rellenados por js/js.js -->
                <div class="card border-primary">
                    <div class="card-body">
                        <h5 class="card-title">Recibí de: <span id="demo1"></span></h5>
                        <p class="card-text">La cantidad de: <span id="demo2"></span></p>
                        <p class="card-text">Por: <span id="demo3"></span></p>

                        <div class="mt-3 d-flex align-items-center gap-2">
                            <span><strong>€</strong> euros</span>
                            <span
                                class="border border-2 border-dark d-inline-flex align-items-center justify-content-center px-2"
                                style="min-width: 100px; height: 30px;"
                                id="demo4"
                            ></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Cerrar
                </button>
                <button type="button" class="btn btn-primary" onclick="factura()">Crear</button>
                <button type="button" class="btn btn-danger" onclick="window.print()">Imprimir</button>
            </div>
        </div>
    </div>
</div>

<!-- ========== Modal 2: Crear Facturas ========== -->
<div
    class="modal fade"
    id="modalId2"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    role="dialog"
    aria-labelledby="modalTitleFactura"
    aria-hidden="true"
>
    <div
        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg"
        role="document"
    >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleFactura">
                    Crear Factura
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-0">Aquí puedes completar los campos de la factura.</p>
            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Cerrar
                </button>
                <button type="button" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>