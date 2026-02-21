<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .signature-pad canvas { border: 1px solid #ccc; background: #fff; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="container mt-4">
        <h2><i class="bi bi-clipboard2-plus"></i> Nuevo Reporte de Mantenimiento</h2>
        <form id="formMantenimiento" enctype="multipart/form-data">
            <!-- Datos generales -->
            <div class="card mt-3">
                <div class="card-header">Información General</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Sistema *</label>
                            <select class="form-select" name="sistema_id" id="sistema_id" required>
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Técnico *</label>
                            <select class="form-select" name="tecnico_id" id="tecnico_id" required>
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label>Tipo Mantenimiento *</label>
                            <select class="form-select" name="tipo_mantenimiento" required>
                                <option value="preventivo">Preventivo</option>
                                <option value="correctivo">Correctivo</option>
                                <option value="emergencia">Emergencia</option>
                                <option value="diagnostico">Diagnóstico</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Fecha Inicio</label>
                            <input type="datetime-local" class="form-control" name="fecha_inicio" id="fecha_inicio">
                        </div>
                        <div class="col-md-4">
                            <label>Fecha Fin</label>
                            <input type="datetime-local" class="form-control" name="fecha_fin" id="fecha_fin">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actividades por componente (dinámico) -->
            <div class="card mt-3">
                <div class="card-header">Actividades Realizadas por Componente</div>
                <div class="card-body">
                    <div id="actividades-container"></div>
                    <button type="button" class="btn btn-sm btn-primary" id="btnAgregarActividad">
                        <i class="bi bi-plus-circle"></i> Agregar Actividad
                    </button>
                </div>
            </div>

            <!-- Mediciones Técnicas (dinámico) -->
            <div class="card mt-3">
                <div class="card-header">Mediciones</div>
                <div class="card-body">
                    <div id="mediciones-container"></div>
                    <button type="button" class="btn btn-sm btn-primary" id="btnAgregarMedicion">
                        <i class="bi bi-plus-circle"></i> Agregar Medición
                    </button>
                </div>
            </div>

            <!-- Repuestos (dinámico) -->
            <div class="card mt-3">
                <div class="card-header">Repuestos Utilizados</div>
                <div class="card-body">
                    <div id="repuestos-container"></div>
                    <button type="button" class="btn btn-sm btn-primary" id="btnAgregarRepuesto">
                        <i class="bi bi-plus-circle"></i> Agregar Repuesto
                    </button>
                </div>
            </div>

            <!-- Checklist Dinámico -->
            <div class="card mt-3" id="card-checklist" style="display:none;">
                <div class="card-header">Checklist de Mantenimiento</div>
                <div class="card-body" id="checklist-container"></div>
            </div>

            <!-- Observaciones y Recomendaciones -->
            <div class="card mt-3">
                <div class="card-header">Observaciones</div>
                <div class="card-body">
                    <textarea class="form-control" name="observaciones" rows="3" placeholder="Observaciones..."></textarea>
                    <textarea class="form-control mt-2" name="recomendaciones" rows="2" placeholder="Recomendaciones..."></textarea>
                </div>
            </div>

            <!-- Firma Digital -->
            <div class="card mt-3">
                <div class="card-header">Firma del Responsable</div>
                <div class="card-body">
                    <canvas id="signatureCanvas" width="400" height="200"></canvas>
                    <input type="hidden" name="firma_digital" id="firma_digital">
                    <button type="button" class="btn btn-sm btn-secondary mt-2" id="btnLimpiarFirma">Limpiar</button>
                </div>
            </div>

            <!-- Próximo Mantenimiento -->
            <div class="card mt-3">
                <div class="card-header">Programación</div>
                <div class="card-body">
                    <label>Próximo Mantenimiento</label>
                    <input type="date" class="form-control" name="proximo_mantenimiento" id="proximo_mantenimiento">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar Reporte</button>
                <a href="/views/mantenimientos/listar.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="/assets/js/mantenimientos.js"></script>
</body>
</html>