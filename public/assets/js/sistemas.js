// Clase principal para manejo de sistemas
class SistemaManager {
    constructor() {
        this.apiUrl = '/api/sistemas.php';
        this.initEventListeners();
    }

    initEventListeners() {
        // Formulario de registro
        const form = document.getElementById('formRegistroSistema');
        if (form) {
            form.addEventListener('submit', (e) => this.handleSubmit(e));
        }

        // Botones de eliminar
        document.querySelectorAll('.btn-eliminar-sistema').forEach(btn => {
            btn.addEventListener('click', (e) => this.confirmarEliminacion(e));
        });
    }

    async handleSubmit(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        // Procesar componentes si existen
        data.componentes = this.getComponentesAsignados();

        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                await Swal.fire({
                    icon: 'success',
                    title: '¡Registro Exitoso!',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: true
                });

                window.location.href = `/sistemas/ver.php?id=${result.data.id}`;
            } else {
                throw new Error(result.message);
            }

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Error al registrar el sistema',
                confirmButtonColor: '#3085d6'
            });
        }
    }

    confirmarEliminacion(e) {
        const btn = e.currentTarget;
        const sistemaId = btn.dataset.id;
        const sistemaNombre = btn.dataset.nombre;

        Swal.fire({
            title: '¿Estás seguro?',
            html: `Vas a dar de baja el sistema:<br><strong>${sistemaNombre}</strong>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, dar de baja',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.eliminarSistema(sistemaId);
            }
        });
    }

    async eliminarSistema(id) {
        try {
            const response = await fetch(`${this.apiUrl}?id=${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El sistema ha sido dado de baja',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message,
                confirmButtonColor: '#3085d6'
            });
        }
    }

    getComponentesAsignados() {
        const componentes = [];
        document.querySelectorAll('.componente-item').forEach(item => {
            componentes.push({
                id: item.dataset.componenteId,
                capacidad_asignada: item.querySelector('.capacidad-asignada')?.value,
                zona: item.querySelector('.zona-instalacion')?.value
            });
        });
        return componentes;
    }

    static async mostrarAlerta(tipo, mensaje) {
        const config = {
            success: {
                icon: 'success',
                title: '¡Éxito!',
                timer: 2000
            },
            error: {
                icon: 'error',
                title: 'Error',
                confirmButtonColor: '#3085d6'
            },
            warning: {
                icon: 'warning',
                title: 'Advertencia',
                confirmButtonColor: '#3085d6'
            }
        };

        return Swal.fire({
            ...config[tipo],
            text: mensaje,
            showConfirmButton: config[tipo].timer ? false : true
        });
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.sistemaManager = new SistemaManager();
});