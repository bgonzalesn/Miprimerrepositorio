class ComponenteManager {
    constructor() {
        this.apiUrl = '/api/componentes.php';
        this.modal = new bootstrap.Modal(document.getElementById('modalComponente'));
        this.initEventListeners();
        this.cargarComponentes();
    }

    initEventListeners() {
        // Formulario de registro/edición
        document.getElementById('formComponente').addEventListener('submit', (e) => {
            e.preventDefault();
            this.guardarComponente();
        });

        // Filtros
        document.getElementById('filtroTipo').addEventListener('change', () => this.cargarComponentes());
        document.getElementById('filtroEstado').addEventListener('change', () => this.cargarComponentes());
        document.getElementById('filtroBusqueda').addEventListener('keyup', 
            debounce(() => this.cargarComponentes(), 500)
        );
        document.getElementById('btnLimpiarFiltros').addEventListener('click', () => {
            document.getElementById('filtroTipo').value = '';
            document.getElementById('filtroEstado').value = '';
            document.getElementById('filtroBusqueda').value = '';
            this.cargarComponentes();
        });

        // Reset modal al cerrar
        document.getElementById('modalComponente').addEventListener('hidden.bs.modal', () => {
            document.getElementById('formComponente').reset();
            document.getElementById('componenteId').value = '';
            document.getElementById('modalTitle').innerHTML = 'Registrar Componente';
        });
    }

    async cargarComponentes() {
        const tbody = document.getElementById('tabla-body');
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </td>
            </tr>
        `;

        const filtros = new URLSearchParams({
            tipo: document.getElementById('filtroTipo').value,
            estado: document.getElementById('filtroEstado').value,
            busqueda: document.getElementById('filtroBusqueda').value
        });

        try {
            const response = await fetch(`${this.apiUrl}?${filtros}`);
            const result = await response.json();

            if (result.success) {
                this.renderizarTabla(result.data);
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        Error al cargar los componentes
                    </td>
                </tr>
            `;
        }
    }

    renderizarTabla(componentes) {
        const tbody = document.getElementById('tabla-body');
        
        if (componentes.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        No se encontraron componentes
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = componentes.map(c => `
            <tr>
                <td><strong>${c.numero_serie}</strong></td>
                <td>${this.formatTipo(c.tipo)}</td>
                <td>${c.marca || '-'} ${c.modelo ? '/ ' + c.modelo : ''}</td>
                <td>${c.capacidad_btu ? c.capacidad_btu.toLocaleString() + ' BTU' : '-'}</td>
                <td>${c.tipo_refrigerante || '-'}</td>
                <td>
                    <span class="badge bg-${this.getEstadoColor(c.estado)}">
                        ${this.formatEstado(c.estado)}
                    </span>
                </td>
                <td>${c.fecha_fabricacion || '-'}</td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="componenteManager.verDetalle(${c.id})">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="componenteManager.editar(${c.id})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="componenteManager.confirmarEliminar(${c.id}, '${c.numero_serie}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async guardarComponente() {
        const formData = new FormData(document.getElementById('formComponente'));
        const data = Object.fromEntries(formData.entries());
        const esEdicion = data.id !== '';

        try {
            const response = await fetch(this.apiUrl + (esEdicion ? `/${data.id}` : ''), {
                method: esEdicion ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.modal.hide();
                await Swal.fire({
                    icon: 'success',
                    title: esEdicion ? '¡Actualizado!' : '¡Registrado!',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                this.cargarComponentes();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Error al guardar el componente'
            });
        }
    }

    async editar(id) {
        try {
            const response = await fetch(`${this.apiUrl}/${id}`);
            const result = await response.json();

            if (result.success) {
                const c = result.data;
                document.getElementById('componenteId').value = c.id;
                document.getElementById('tipo').value = c.tipo;
                document.getElementById('numeroSerie').value = c.numero_serie;
                document.getElementById('marca').value = c.marca || '';
                document.getElementById('modelo').value = c.modelo || '';
                document.getElementById('capacidadBTU').value = c.capacidad_btu || '';
                document.getElementById('tipoRefrigerante').value = c.tipo_refrigerante || '';
                document.getElementById('consumoElectrico').value = c.consumo_electrico || '';
                document.getElementById('fechaFabricacion').value = c.fecha_fabricacion || '';
                document.getElementById('estado').value = c.estado || 'activo';
                
                document.getElementById('modalTitle').innerHTML = 'Editar Componente';
                this.modal.show();
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar el componente', 'error');
        }
    }

    async verDetalle(id) {
        try {
            const response = await fetch(`${this.apiUrl}/${id}`);
            const result = await response.json();

            if (result.success) {
                const c = result.data;
                const html = `
                    <dl class="row">
                        <dt class="col-sm-5">Número de Serie:</dt>
                        <dd class="col-sm-7"><strong>${c.numero_serie}</strong></dd>
                        
                        <dt class="col-sm-5">Tipo:</dt>
                        <dd class="col-sm-7">${this.formatTipo(c.tipo)}</dd>
                        
                        <dt class="col-sm-5">Marca:</dt>
                        <dd class="col-sm-7">${c.marca || '-'}</dd>
                        
                        <dt class="col-sm-5">Modelo:</dt>
                        <dd class="col-sm-7">${c.modelo || '-'}</dd>
                        
                        <dt class="col-sm-5">Capacidad:</dt>
                        <dd class="col-sm-7">${c.capacidad_btu ? c.capacidad_btu.toLocaleString() + ' BTU (' + c.capacidad_toneladas + ' TR)' : '-'}</dd>
                        
                        <dt class="col-sm-5">Refrigerante:</dt>
                        <dd class="col-sm-7">${c.tipo_refrigerante || '-'}</dd>
                        
                        <dt class="col-sm-5">Consumo:</dt>
                        <dd class="col-sm-7">${c.consumo_electrico ? c.consumo_electrico + ' kW' : '-'}</dd>
                        
                        <dt class="col-sm-5">Fecha Fabricación:</dt>
                        <dd class="col-sm-7">${c.fecha_fabricacion || '-'}</dd>
                        
                        <dt class="col-sm-5">Estado:</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-${this.getEstadoColor(c.estado)}">
                                ${this.formatEstado(c.estado)}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-5">Registrado:</dt>
                        <dd class="col-sm-7">${c.created_at}</dd>
                    </dl>
                `;
                
                document.getElementById('detalleBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('modalDetalle')).show();
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar el detalle', 'error');
        }
    }

    confirmarEliminar(id, serie) {
        Swal.fire({
            title: '¿Eliminar componente?',
            html: `Se dará de baja el componente:<br><strong>${serie}</strong>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.eliminarComponente(id);
            }
        });
    }

    async eliminarComponente(id) {
        try {
            const response = await fetch(`${this.apiUrl}/${id}`, {
                method: 'DELETE'
            });
            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Eliminado',
                    text: result.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                this.cargarComponentes();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'No se pudo eliminar el componente'
            });
        }
    }

    // Helper functions
    formatTipo(tipo) {
        const tipos = {
            'condensador': 'Condensador',
            'evaporador': 'Evaporador',
            'unidad_exterior': 'Unidad Exterior',
            'unidad_interior': 'Unidad Interior',
            'chiller': 'Chiller',
            'fan_coil': 'Fan Coil',
            'torre_enfriamiento': 'Torre Enfriam.',
            'unidad_paquete': 'Paquete'
        };
        return tipos[tipo] || tipo;
    }

    getEstadoColor(estado) {
        const colores = {
            'activo': 'success',
            'inactivo': 'secondary',
            'reemplazado': 'danger',
            'reparacion': 'warning'
        };
        return colores[estado] || 'secondary';
    }

    formatEstado(estado) {
        const estados = {
            'activo': 'Activo',
            'inactivo': 'Inactivo',
            'reemplazado': 'Reemplazado',
            'reparacion': 'En reparación'
        };
        return estados[estado] || estado;
    }
}

// Debounce para búsqueda
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Inicializar
let componenteManager;
document.addEventListener('DOMContentLoaded', () => {
    componenteManager = new ComponenteManager();
});