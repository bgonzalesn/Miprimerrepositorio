class AuthManager {
    constructor() {
        this.apiUrl = '/api/auth.php';
        this.initLoginForm();
    }

    initLoginForm() {
        const form = document.getElementById('loginForm');
        if (form) {
            form.addEventListener('submit', (e) => this.handleLogin(e));
        }
    }

    async handleLogin(e) {
        e.preventDefault();

        const btn = document.getElementById('btnLogin');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Verificando...';
        btn.disabled = true;

        const formData = new FormData(e.target);
        const data = {
            email: formData.get('email'),
            password: formData.get('password'),
            remember_me: formData.get('remember_me') === 'on'
        };

        try {
            const response = await fetch(`${this.apiUrl}/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                // Guardar token para API calls
                if (result.data.token) {
                    localStorage.setItem('auth_token', result.data.token);
                    this.setAuthorizationHeader(result.data.token);
                }

                // Redirigir según rol
                const rol = result.data.usuario.rol;
                this.redirectByRole(rol);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de autenticación',
                    text: result.message,
                    confirmButtonColor: '#667eea'
                });
                btn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión';
                btn.disabled = false;
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo conectar al servidor'
            });
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión';
            btn.disabled = false;
        }
    }

    redirectByRole(rol) {
        const urls = {
            'admin': '/dashboard.php',
            'supervisor': '/dashboard.php',
            'tecnico': '/views/mantenimientos/listar.php',
            'cliente': '/views/reportes/mis-equipos.php'
        };
        window.location.href = urls[rol] || '/dashboard.php';
    }

    setAuthorizationHeader(token) {
        // Para usar en peticiones AJAX futuras
        window.authorizationHeader = `Bearer ${token}`;
    }

    async checkAuth() {
        try {
            const response = await fetch(`${this.apiUrl}/me`);
            const result = await response.json();
            return result.success ? result.data : null;
        } catch (error) {
            return null;
        }
    }

    async logout() {
        try {
            await fetch(`${this.apiUrl}/logout`, { method: 'POST' });
            localStorage.removeItem('auth_token');
            window.location.href = '/login.php';
        } catch (error) {
            console.error('Error al cerrar sesión');
        }
    }
}

// Inicializar
const authManager = new AuthManager();