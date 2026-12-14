const form = document.getElementById('forgot-form');
const apiBaseUrl = form.dataset.apiBaseUrl;
const errorContainer = document.getElementById('forgot-error');
const successContainer = document.getElementById('forgot-success');

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;
    errorContainer.hidden = true;
    successContainer.hidden = true;

    try {
        const response = await fetch(`${apiBaseUrl}/api/forgot-password`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ email: form.email.value }),
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || Object.values(data.errors || {}).flat().join(' '));
        }

        successContainer.textContent = data.message;
        successContainer.hidden = false;
    } catch (error) {
        errorContainer.textContent = error.message || 'No fue posible conectar con la API.';
        errorContainer.hidden = false;
    } finally {
        button.disabled = false;
    }
});
