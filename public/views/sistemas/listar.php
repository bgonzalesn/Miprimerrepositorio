<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistemas HVAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-diagram-3"></i> Sistemas de Climatización</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSistema">
                <i class="bi bi-plus-circle"></i> Nuevo Sistema
            </button>
        </div>

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Sede</label>
                        <select class="form-select" id="filtroSede">
                            <option value="">Todas</option>
                            <!-- Se cargarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipo de Sistema</label>
                        <select class="form-select" id="filtroTipo">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="mantenimiento">En mantenimiento</option>
                            <option value="baja">Baja</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="busqueda" placeholder="Código o nombre">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Sede</th>
                                <th>Capacidad</th>
                                <th>Componentes</th>
                                <th>Próx. Mant.</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-sistemas">
                            <tr>
                                <td colspan="9" class="text-center">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Sistema (registro/edición) -->
    <div class="modal fade" id="modalSistema" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formSistema">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Registrar Sistema</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="sistemaId" name="id">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Código del Sistema *</label>
                                <input type="text" class="form-control" id="codigo" name="codigo" required>
                                <div class="form-text">Ej: SPLIT-001, VRF-P3, CH-01</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Tipo de Sistema *</label>
                                <select class="form-select" id="tipoSistemaId" name="tipo_sistema_id" required>
                                    <option value="">Seleccione...</option>
                                    <!-- Se cargarán dinámicamente -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sede *</label>
                                <select class="form-select" id="sedeId" name="sede_id" required>
                                    <option value="">Seleccione...</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Capacidad Total (BTU)</label>
                                <input type="number" class="form-control" id="capacidadTotal" name="capacidad_total" min="6000">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Frecuencia Mantenimiento</label>
                                <select class="form-select" id="frecuencia" name="frecuencia_mantenimiento">
                                    <option value="mensual">Mensual</option>
                                    <option value="bimestral">Bimestral</option>
                                    <option value="trimestral" selected>Trimestral</option>
                                    <option value="semestral">Semestral</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha Instalación</label>
                                <input type="date" class="form-control" id="fechaInstalacion" name="fecha_instalacion">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Próximo Mantenimiento</label>
                                <input type="date" class="form-control" id="proximoMantenimiento" name="proximo_mantenimiento">
                            </div>
                        </div>

                        <hr>
                        <h6 class="mb-3">Componentes Asignados</h6>
                        <div id="componentesContainer">
                            <!-- Se agregarán dinámicamente -->
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAgregarComponente">
                            <i class="bi bi-plus-circle"></i> Agregar Componente
                        </button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Sistema</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de detalle de sistema -->
    <div class="modal fade" id="modalDetalle" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle del Sistema</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalleBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/sistemas.js"></script>
</body>
</html>