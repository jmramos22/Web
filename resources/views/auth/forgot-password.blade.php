<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - Tutorías UAS</title>
    @vite('resources/css/registerblade.css')
    @vite('resources/js/forgot-password.js')
</head>
<body>
    <main class="register-page">
        <section class="register-intro" aria-label="Tutorías UAS">
            <p class="brand-label">UNIVERSIDAD AUTÓNOMA DE SINALOA</p>
            <h1>Recupera tu acceso</h1>
            <p class="intro-copy">Te enviaremos instrucciones al correo institucional asociado a tu cuenta.</p>
        </section>
        <section class="register-card" aria-labelledby="forgot-title">
            <p class="card-eyebrow">SEGURIDAD DE LA CUENTA</p>
            <h2 id="forgot-title">Restablecer contraseña</h2>
            <div id="forgot-error" class="error-list" role="alert" hidden></div>
            <div id="forgot-success" class="success-list" role="status" hidden></div>
            <form id="forgot-form" data-api-base-url="{{ rtrim((string) config('services.api.base_url'), '/') }}">
                <div class="form-group">
                    <label for="email">Correo institucional</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="nombre@uas.edu.mx" required>
                </div>
                <button type="submit">Enviar instrucciones</button>
            </form>
            <div class="links"><p><a href="/login">Volver a iniciar sesión</a></p></div>
        </section>
    </main>
</body>
</html>
