const form = document.getElementById('reset-form');
const apiBaseUrl = form.dataset.apiBaseUrl;
const params = new URLSearchParams(window.location.search);
const message = document.getElementById('reset-message');

form.elements.token.value = params.get('token') || '';
form.elements.email.value = params.get('email') || '';

if (!form.elements.token.value || !form.elements.email.value) {
    message.textContent = 'El enlace está incompleto. Solicita uno nuevo para continuar.';
    form.querySelector('button[type="submit"]').disabled = true;
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;
    message.textContent = '';

    try {
        const response = await fetch(`${apiBaseUrl}/api/reset-password`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({
                token: form.elements.token.value,
                email: form.elements.email.value,
                password: form.elements.password.value,
                password_confirmation: form.elements.password_confirmation.value,
            }),
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || Object.values(data.errors || {}).flat().join(' '));
        }

        form.hidden = true;
        message.textContent = `${data.message} Redirigiendo al inicio de sesión...`;
        window.setTimeout(() => window.location.assign('/login'), 2500);
    } catch (error) {
        message.textContent = error.message || 'No fue posible conectar con la API.';
        button.disabled = false;
    }
});
