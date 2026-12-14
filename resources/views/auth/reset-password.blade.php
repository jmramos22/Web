<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear nueva contraseña - Tutorías UAS</title>
    @vite('resources/css/registerblade.css')
    @vite('resources/js/reset-password.js')
</head>
<body>
    <main class="register-page">
        <section class="register-intro" aria-label="Tutorías UAS">
            <p class="brand-label">UNIVERSIDAD AUTÓNOMA DE SINALOA</p>
            <h1>Protege tu cuenta</h1>
            <p class="intro-copy">Elige una contraseña segura para continuar usando Tutorías UAS.</p>
        </section>
        <section class="register-card" aria-labelledby="reset-title">
            <p class="card-eyebrow">SEGURIDAD DE LA CUENTA</p>
            <h2 id="reset-title">Nueva contraseña</h2>
            <div id="reset-message" role="status" aria-live="polite"></div>
            <form id="reset-form" data-api-base-url="{{ rtrim((string) config('services.api.base_url'), '/') }}">
                <input id="reset-token" name="token" type="hidden">
                <input id="reset-email" name="email" type="hidden">
                <div class="form-group">
                    <label for="password">Contraseña nueva</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>
                    <small>Al menos 12 caracteres, mayúsculas, minúsculas, números y símbolos.</small>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
                </div>
                <button type="submit">Actualizar contraseña</button>
            </form>
            <div class="links"><p><a href="/login">Volver a iniciar sesión</a></p></div>
        </section>
    </main>
</body>
</html>
