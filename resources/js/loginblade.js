const form = document.getElementById('login-form');
const apiBaseUrl = form.dataset.apiBaseUrl;

// Procesa el inicio de sesión, muestra los errores de la API y redirige si las credenciales son válidas.
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const errorContainer = document.getElementById('error-container');
    const errorList = document.getElementById('error-list');

    // Ocultar errores previos
    errorContainer.style.display = 'none';
    errorList.innerHTML = '';

    // Validar campos vacíos antes de enviar la solicitud
    try {
        const res = await fetch(`${apiBaseUrl}/api/login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                correo_institucional: form.correo_institucional.value,
                password: form.password.value,
            }),
        });

        // Analizar la respuesta de la API
        const data = await res.json();

        // Manejar la respuesta de la API
        if (res.ok) {
            // Login exitoso: guardar token y redirigir
            localStorage.setItem('auth_token', data.token);
            const userRole = data.user?.rol;
            
            if (userRole === 'ADMIN') {
                window.location.href = '/panel-admin';
            } else if (userRole === 'TUTOR') {
                window.location.href = '/panel/tutor';
            } else {
                window.location.href = '/panel'; // Por defecto, panel de estudiante
            }
            
            // Limpiar el formulario después de un inicio de sesión exitoso
        } else {
            // Mostrar errores de validación o credenciales incorrectas
            errorContainer.style.display = 'block';
            if (data.code === 'email_not_verified') {
                if (data.token) {
                    localStorage.setItem('auth_token', data.token);
                    document.getElementById('verification-resend').hidden = false;
                }
                const li = document.createElement('li');
                li.textContent = data.message;
                errorList.appendChild(li);
                return;
            }
            if (data.errors) {
                // Convierte los errores recibidos en elementos de lista para mostrarlos al usuario.
                Object.values(data.errors).flat().forEach(msg => {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    errorList.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.textContent = data.message || 'Credenciales incorrectas';
                errorList.appendChild(li);
            }
        }
    } catch (err) {
        errorContainer.style.display = 'block';
        const li = document.createElement('li');
        li.textContent = 'No fue posible conectar con la API.';
        errorList.appendChild(li);
        console.error(err);
    }
});

document.getElementById('resend-verification-btn').addEventListener('click', async (event) => {
    const button = event.currentTarget;
    const message = document.getElementById('verification-message');
    button.disabled = true;

    try {
        const response = await fetch(`${apiBaseUrl}/api/email/verification-notification`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
            },
        });
        const data = await response.json();
        message.textContent = data.message || 'No se pudo reenviar el correo.';
    } catch (error) {
        message.textContent = 'No fue posible conectar con la API.';
        console.error(error);
    } finally {
        button.disabled = false;
    }
});