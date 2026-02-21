<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Componentes - Sistema HVAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="/assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-motherboard"></i> Gestión de Componentes</h2>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalComponente">
                        <i class="bi bi-plus-circle"></i> Nuevo Componente
                    </button>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Tipo</label>
                                <select class="form-select" id="filtroTipo">
                                    <option value="">Todos</option>
                                    <option value="condensador">Condensador</option>
                                    <option value="evaporador">Evaporador</option>
                                    <option value="unidad_exterior">Unidad Exterior</option>
                                    <option value="unidad_interior">Unidad Interior</option>
                                    <option value="chiller">Chiller</option>
                                    <option value="fan_coil">Fan Coil</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select" id="filtroEstado">
                                    <option value="">Todos</option>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="reemplazado">Reemplazado</option>
                                    <option value="reparacion">En reparación</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Buscar</label>
                                <input type="text" class="form-control" id="filtroBusqueda" 
                                       placeholder="N° Serie, marca, modelo...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-secondary w-100" id="btnLimpiarFiltros">
                                    <i class="bi bi-eraser"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de componentes -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tablaComponentes">
                                <thead class="table-light">
                                    <tr>
                                        <th>N° Serie</th>
                                        <th>Tipo</th>
                                        <th>Marca/Modelo</th>
                                        <th>Capacidad</th>
                                        <th>Refrigerante</th>
                                        <th>Estado</th>
                                        <th>F. Fabricación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-body">
                                    <!-- Se carga vía AJAX -->
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para registro/edición -->
    <div class="modal fade" id="modalComponente" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> 
                        <span id="modalTitle">Registrar Componente</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formComponente">
                    <div class="modal-body">
                        <input type="hidden" id="componenteId" name="id">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tipo de Componente *</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="condensador">Condensador</option>
                                    <option value="evaporador">Evaporador</option>
                                    <option value="unidad_exterior">Unidad Exterior</option>
                                    <option value="unidad_interior">Unidad Interior</option>
                                    <option value="chiller">Chiller</option>
                                    <option value="fan_coil">Fan Coil</option>
                                    <option value="torre_enfriamiento">Torre de Enfriamiento</option>
                                    <option value="unidad_paquete">Unidad Paquete</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Número de Serie *</label>
                                <input type="text" class="form-control" id="numeroSerie" 
                                       name="numero_serie" required maxlength="100">
                                <div class="form-text">Identificador único del equipo</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Marca</label>
                                <input type="text" class="form-control" id="marca" name="marca" maxlength="50">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Modelo</label>
                                <input type="text" class="form-control" id="modelo" name="modelo" maxlength="50">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Capacidad (BTU)</label>
                                <input type="number" class="form-control" id="capacidadBTU" 
                                       name="capacidad_btu" min="6000" max="600000" step="1000">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo Refrigerante</label>
                                <input type="text" class="form-control" id="tipoRefrigerante" 
                                       name="tipo_refrigerante" placeholder="Ej: R410A" maxlength="30">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Consumo (kW)</label>
                                <input type="number" class="form-control" id="consumoElectrico" 
                                       name="consumo_electrico" min="0" max="1000" step="0.1">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Fecha Fabricación</label>
                                <input type="date" class="form-control" id="fechaFabricacion" 
                                       name="fecha_fabricacion">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="reparacion">En reparación</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnGuardar">
                            <i class="bi bi-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de detalle -->
    <div class="modal fade" id="modalDetalle" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-info-circle"></i> Detalle del Componente
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalleBody">
                    <!-- Se llena dinámicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/componentes.js"></script>
</body>
</html>