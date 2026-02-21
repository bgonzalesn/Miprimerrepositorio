<div class="modal fade" id="modalTecnico" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTecnicoTitle">
                    <i class="bi bi-person-plus-fill"></i> 
                    Registrar Técnico
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTecnico">
                <div class="modal-body">
                    <input type="hidden" id="tecnicoId" name="id">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Documento de Identidad *</label>
                            <input type="text" class="form-control" id="documentoIdentidad" 
                                   name="documento_identidad" required maxlength="20">
                            <div class="form-text">DNI, CE, RUC, etc.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombreCompleto" 
                                   name="nombre_completo" required maxlength="100">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Licencia</label>
                            <input type="text" class="form-control" id="licencia" 
                                   name="licencia" maxlength="50">
                            <div class="form-text">Número de licencia HVAC</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Especialidad</label>
                            <select class="form-select" id="especialidad" name="especialidad">
                                <option value="">Seleccione...</option>
                                <option value="Split">Split</option>
                                <option value="VRF">VRF/VRV</option>
                                <option value="Chiller">Chiller</option>
                                <option value="Paquete">Paquete</option>
                                <option value="General">General</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" 
                                   name="email" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" 
                                   name="telefono" maxlength="20" placeholder="+51 999 999 999">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select class="form-select" id="estado" name="estado">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="vacaciones">Vacaciones</option>
                                <option value="licencia">Licencia</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>