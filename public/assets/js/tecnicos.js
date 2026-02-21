class TecnicoManager {
    constructor() {
        this.apiUrl = '/api/tecnicos.php';
        this.modal = new bootstrap.Modal(document.getElementById('modalTecnico'));
        this.initEventListeners();
        this.cargarTecnicos();
    }

    initEventListeners() {
        // Formulario
        document.getElementById('formTecnico').addEventListener('submit', (e) => this.guardar(e));

        // Filtros
        document.getElementById('filtroEstado').addEventListener('change', () => this.cargarTecnicos());
        document.getElementById('filtroEspecialidad').addEventListener('change', () => this.cargarTecnicos());
        document.getElementById('filtroBusqueda').addEventListener('keyup', 
            debounce(() => this.cargarTecnicos(), 500)
        );
        document.getElementById('btnLimpiarFiltros').addEventListener('click', () => {
            document.getElementById('filtroEstado').value = '';
            document.getElementById('filtroEspecialidad').value = '';
            document.getElementById('filtroBusqueda').value = '';
            this.cargarTecnicos();
        });

        // Reset modal
        document.getElementById('modalTecnico').addEventListener('hidden.bs.modal', () => {
            document.getElementById('formTecnico').reset();
            document.getElementById('tecnicoId').value = '';
            document.getElementById('modalTecnicoTitle').innerHTML = 
                '<i class="bi bi-person-plus-fill"></i> Registrar Técnico';
        });
    }

    async cargarTecnicos() {
        const tbody = document.getElementById('tablaBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </td>
            </tr>
        `;

        const params = new URLSearchParams({
            estado: document.getElementById('filtroEstado').value,
            especialidad: document.getElementById('filtroEspecialidad').value,
            busqueda: document.getElementById('filtroBusqueda').value
        });

        try {
            const response = await fetch(`${this.apiUrl}?${params}`);
            const result = await response.json();

            if (result.success) {
                this.renderizarTabla(result.data);
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger">
                        Error al cargar los técnicos
                    </td>
                </tr>
            `;
        }
    }

    renderizarTabla(tecnicos) {
        const tbody = document.getElementById('tablaBody');
        
        if (tecnicos.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No se encontraron técnicos
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = tecnicos.map(t => `
            <tr>
                <td><strong>${t.documento_identidad}</strong></td>
                <td>${t.nombre_completo}</td>
                <td>${t.licencia || '-'}</td>
                <td>${t.especialidad || '-'}</td>
                <td>
                    <i class="bi bi-envelope"></i> ${t.email}<br>
                    <i class="bi bi-telephone"></i> ${t.telefono || '-'}
                </td>
                <td>
                    <span class="badge bg-${this.getEstadoColor(t.estado)}">
                        ${this.formatEstado(t.estado)}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick="tecnicoManager.editar(${t.id})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" 
                            onclick="tecnicoManager.confirmarEliminar(${t.id}, '${t.nombre_completo}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async guardar(e) {
        e.preventDefault();

        const formData = new FormData(document.getElementById('formTecnico'));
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
                this.cargarTecnicos();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Error al guardar el técnico'
            });
        }
    }

    async editar(id) {
        try {
            const response = await fetch(`${this.apiUrl}/${id}`);
            const result = await response.json();

            if (result.success) {
                const t = result.data;
                
                document.getElementById('tecnicoId').value = t.id;
                document.getElementById('documentoIdentidad').value = t.documento_identidad;
                document.getElementById('nombreCompleto').value = t.nombre_completo;
                document.getElementById('licencia').value = t.licencia || '';
                document.getElementById('especialidad').value = t.especialidad || '';
                document.getElementById('email').value = t.email;
                document.getElementById('telefono').value = t.telefono || '';
                document.getElementById('estado').value = t.estado;

                document.getElementById('modalTecnicoTitle').innerHTML = 
                    '<i class="bi bi-pencil-square"></i> Editar Técnico';
                this.modal.show();
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar el técnico', 'error');
        }
    }

    confirmarEliminar(id, nombre) {
        Swal.fire({
            title: '¿Eliminar técnico?',
            html: `Se cambiará el estado a <strong>inactivo</strong> del técnico:<br>${nombre}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.eliminar(id);
            }
        });
    }

    async eliminar(id) {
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
                this.cargarTecnicos();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'No se pudo eliminar el técnico'
            });
        }
    }

    getEstadoColor(estado) {
        const colores = {
            'activo': 'success',
            'inactivo': 'secondary',
            'vacaciones': 'warning',
            'licencia': 'info'
        };
        return colores[estado] || 'secondary';
    }

    formatEstado(estado) {
        const estados = {
            'activo': 'Activo',
            'inactivo': 'Inactivo',
            'vacaciones': 'Vacaciones',
            'licencia': 'Licencia'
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
let tecnicoManager;
document.addEventListener('DOMContentLoaded', () => {
    tecnicoManager = new TecnicoManager();
});