class MantenimientoManager {
    constructor() {
        this.apiReportes = '/api/reportes.php';
        this.apiSistemas = '/api/sistemas.php';
        this.apiComponentes = '/api/componentes.php';
        this.apiTecnicos = '/api/tecnicos.php';
        this.apiChecklist = '/api/checklist.php';
        
        this.signaturePad = null;
        this.init();
    }

    async init() {
        await this.cargarSelectores();
        this.initSignaturePad();
        this.initEventListeners();
    }

    initSignaturePad() {
        const canvas = document.getElementById('signatureCanvas');
        if (canvas) {
            this.signaturePad = new SignaturePad(canvas);
        }
    }

    initEventListeners() {
        document.getElementById('formMantenimiento').addEventListener('submit', (e) => this.guardar(e));
        document.getElementById('btnAgregarActividad').addEventListener('click', () => this.agregarActividad());
        document.getElementById('btnAgregarMedicion').addEventListener('click', () => this.agregarMedicion());
        document.getElementById('btnAgregarRepuesto').addEventListener('click', () => this.agregarRepuesto());
        document.getElementById('btnLimpiarFirma').addEventListener('click', () => this.signaturePad?.clear());
        document.getElementById('sistema_id').addEventListener('change', (e) => this.cargarChecklist(e.target.value));
    }

    async cargarSelectores() {
        // Cargar sistemas
        const sistemas = await (await fetch(`${this.apiSistemas}?estado=activo`)).json();
        const selectSistema = document.getElementById('sistema_id');
        sistemas.data.forEach(s => {
            selectSistema.innerHTML += `<option value="${s.id}">${s.codigo} - ${s.nombre}</option>`;
        });

        // Cargar técnicos
        const tecnicos = await (await fetch(this.apiTecnicos)).json();
        const selectTecnico = document.getElementById('tecnico_id');
        tecnicos.data.forEach(t => {
            selectTecnico.innerHTML += `<option value="${t.id}">${t.nombre_completo}</option>`;
        });

        // Cargar componentes para actividades
        this.componentes = await (await fetch(`${this.apiComponentes}?estado=activo&limit=500`)).json();
    }

    async cargarChecklist(sistemaId) {
        if (!sistemaId) {
            document.getElementById('card-checklist').style.display = 'none';
            return;
        }
        // Obtener tipo de sistema
        const sistema = await (await fetch(`${this.apiSistemas}/${sistemaId}`)).json();
        const tipoSistemaId = sistema.data.tipo_sistema_id;
        
        const response = await fetch(`${this.apiChecklist}?tipo_sistema_id=${tipoSistemaId}`);
        const items = await response.json();
        
        const container = document.getElementById('checklist-container');
        container.innerHTML = '';
        items.data.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'form-check mb-2';
            div.innerHTML = `
                <input class="form-check-input" type="checkbox" 
                       id="check_${index}" data-item="${item.item}" data-orden="${item.orden}">
                <label class="form-check-label" for="check_${index}">${item.item}</label>
                <textarea class="form-control mt-1 checklist-obs" 
                          style="display:none;" placeholder="Observación..."></textarea>
            `;
            container.appendChild(div);
        });
        document.getElementById('card-checklist').style.display = 'block';
    }

    agregarActividad() {
        const container = document.getElementById('actividades-container');
        const index = container.children.length;
        const options = this.componentes.data.map(c => 
            `<option value="${c.id}">${c.numero_serie} - ${c.marca} ${c.modelo}</option>`
        ).join('');
        const html = `
            <div class="row mb-3 actividad-item">
                <div class="col-md-4">
                    <select class="form-select" name="actividades[${index}][componente_id]" required>
                        <option value="">Seleccione componente</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-6">
                    <textarea class="form-control" name="actividades[${index}][actividad_realizada]" 
                              placeholder="Actividad realizada" required></textarea>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.actividad-item').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    agregarMedicion() {
        const container = document.getElementById('mediciones-container');
        const index = container.children.length;
        const html = `
            <div class="row mb-3 medicion-item">
                <div class="col-md-2">
                    <select class="form-select" name="mediciones[${index}][tipo_medicion]">
                        <option value="temperatura">Temperatura</option>
                        <option value="presion">Presión</option>
                        <option value="amperaje">Amperaje</option>
                        <option value="voltaje">Voltaje</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" name="mediciones[${index}][punto_medicion]" placeholder="Punto">
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control" name="mediciones[${index}][valor_antes]" placeholder="Antes">
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control" name="mediciones[${index}][valor_despues]" placeholder="Después">
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" name="mediciones[${index}][unidad]" placeholder="Unidad" value="°C">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.medicion-item').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    agregarRepuesto() {
        const container = document.getElementById('repuestos-container');
        const index = container.children.length;
        const html = `
            <div class="row mb-3 repuesto-item">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="repuestos[${index}][codigo_repuesto]" placeholder="Código">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="repuestos[${index}][descripcion]" placeholder="Descripción" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control" name="repuestos[${index}][cantidad]" placeholder="Cantidad" required>
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" name="repuestos[${index}][unidad]" placeholder="Unidad" value="unidad">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.repuesto-item').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    async guardar(e) {
        e.preventDefault();

        // Capturar firma
        if (!this.signaturePad.isEmpty()) {
            document.getElementById('firma_digital').value = this.signaturePad.toDataURL();
        }

        const formData = new FormData(document.getElementById('formMantenimiento'));
        const data = Object.fromEntries(formData.entries());

        // Procesar arrays
        data.actividades = this.serializeArray('actividades');
        data.mediciones = this.serializeArray('mediciones');
        data.repuestos = this.serializeArray('repuestos');

        // Procesar checklist
        data.checklist = [];
        document.querySelectorAll('#checklist-container .form-check').forEach((check, idx) => {
            const checkbox = check.querySelector('input[type="checkbox"]');
            const obs = check.querySelector('textarea');
            if (checkbox.checked) {
                data.checklist.push({
                    item: checkbox.dataset.item,
                    estado: 'ok',
                    observacion: obs?.value || null,
                    orden: checkbox.dataset.orden || 0
                });
            }
        });

        try {
            const response = await fetch(this.apiReportes, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                Swal.fire('Éxito', result.message, 'success').then(() => {
                    window.location.href = `/views/mantenimientos/ver.php?id=${result.data.id}`;
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo guardar el reporte', 'error');
        }
    }

    serializeArray(prefix) {
        const items = [];
        document.querySelectorAll(`[name^="${prefix}["]`).forEach(input => {
            const match = input.name.match(/\[(\d+)\]\[(\w+)\]/);
            if (match) {
                const index = match[1];
                const field = match[2];
                if (!items[index]) items[index] = {};
                items[index][field] = input.value;
            }
        });
        return items.filter(i => i);
    }
}

new MantenimientoManager();