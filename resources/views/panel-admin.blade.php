<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador - UAS</title>
    @vite(['resources/css/panel-admin.css', 'resources/js/panel-admin.js'])
</head>
<body style="display: none;">
    <!-- Menú Lateral -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="avatar">A</div>
            <div class="user-info">
                <span class="role-title">PANEL DE</span>
                <span class="role-name">Administrador</span>
            </div>
            <div class="logo-uas">UAS</div>
        </div>
        <div class="sidebar-menu">
            <p class="menu-label">ADMINISTRACIÓN</p>
            <ul>
                <li><a href="#" class="active" id="nav-usuarios"><span class="icon">●</span> Usuarios y Roles</a></li>
                <li><a href="#" id="nav-carreras"><span class="icon">●</span> Catálogo académico</a></li>
                <li><a href="#" id="nav-solicitudes"><span class="icon">●</span> Solicitudes de Tutoría</a></li>
                <li><a href="#" id="nav-postulaciones"><span class="icon">●</span> Postulaciones a Tutor</a></li>
                <li><a href="#" id="nav-reportes"><span class="icon">●</span> Reportes</a></li>
            </ul>
            <ul>
                <li class="logout-item"><a href="#" id="logout-btn"><span class="icon">●</span> Cerrar sesión</a></li>
            </ul>
        </div>
    </aside>

    <!-- Área Principal -->
    <main id="admin-panel" class="main-content" data-api-base-url="{{ rtrim((string) config('services.api.base_url'), '/') }}">
        
        <!-- SECCIÓN 1: USUARIOS (Visible por defecto) -->
        <section id="section-usuarios">
            <header>
                <h2>GESTIÓN DE ROLES</h2>
                <h1>Usuarios del Sistema</h1>
                <p>Administra los usuarios. Las nuevas cuentas de tutor se habilitan al aprobar una postulación.</p>
            </header>
            <div class="card">
                <p id="admin-users-status" class="admin-inline-status" role="status" aria-live="polite" hidden></p>
                <ul id="lista-usuarios" class="data-list">
                    <!-- Llenado dinámicamente por JS -->
                </ul>
            </div>
        </section>

        <!-- SECCIÓN 2: POSTULACIONES (Oculta por defecto) -->
        <section id="section-postulaciones" style="display: none;">
            <header>
                <h2>REVISIÓN ACADÉMICA</h2>
                <h1>Postulaciones para ser tutor</h1>
                <p>Revisa el kardex, las materias propuestas y los temas que domina la persona; después aprueba o rechaza la solicitud.</p>
            </header>
            <div class="card">
                <p id="admin-tutor-applications-status" role="status" aria-live="polite">Cargando postulaciones...</p>
                <ul id="lista-postulaciones-tutor" class="data-list"></ul>
            </div>
        </section>

        <!-- SECCIÓN 3: CARRERAS/MATERIAS (Oculta por defecto) -->
        <section id="section-carreras" style="display: none;">
            <header>
                <h2>GESTIÓN DEL CATÁLOGO</h2>
                <h1>Carreras, semestres y materias</h1>
                <p>Consulta el plan de estudios disponible para las asesorías.</p>
            </header>

            <div class="card career-catalog-actions-card">
                <div>
                    <h3>Plan de estudios</h3>
                    <p>Administra las carreras y consulta las materias organizadas por semestre.</p>
                </div>
                <div class="career-catalog-actions">
                    <button id="show-career-form" class="btn-primary" type="button">+ Agregar carrera</button>
                    <button id="show-career-list" class="btn-secondary" type="button">🔍 Consultar carreras</button>
                </div>
            </div>

            <!-- Formulario de edición de carrera (oculto por defecto) -->
            <div id="career-form-card" class="card add-card career-view" hidden>
                <form id="form-carrera" class="career-editor">
                    <div class="career-editor-heading">
                        <h3 id="career-editor-title">Agregar carrera y plan de estudios</h3>
                        <p>Organiza las materias por semestre. Si todavía no tienes el plan, puedes registrarlo más adelante.</p>
                    </div>
                    <label class="career-name-field" for="nombre-carrera">Nombre de carrera</label>
                    <input type="text" id="nombre-carrera" placeholder="Nombre de carrera..." required>
                    <div class="career-plan-heading">
                        <strong>Plan de estudios</strong>
                        <button id="add-semester" class="btn-secondary" type="button">+ Agregar semestre</button>
                    </div>
                    <div id="career-semester-editor" class="career-semester-editor"></div>
                    <p id="career-empty-semesters" class="career-empty-plan">Aún no agregas semestres. Usa “Agregar semestre” para comenzar.</p>
                    <div class="career-editor-actions">
                        <button id="career-submit" type="submit" class="btn-primary">+ Agregar carrera</button>
                        <button id="career-cancel-edit" type="button" class="btn-secondary" hidden>Cancelar edición</button>
                    </div>
                    <p id="career-editor-status" class="admin-inline-status" role="status" aria-live="polite" hidden></p>
                </form>
            </div>

            <!-- Lista de carreras registradas (oculta por defecto) -->
            <div id="career-list-card" class="card career-view" hidden>
                <div class="career-list-heading">
                    <div>
                        <h3>Carreras registradas</h3>
                        <p>Consulta y administra los planes de estudio existentes.</p>
                    </div>
                </div>
                <p id="admin-careers-status" class="admin-inline-status" role="status" aria-live="polite" hidden></p>
                <ul id="lista-carreras" class="data-list">
                    <!-- Llenado dinámicamente por JS -->
                </ul>
            </div>
        </section>

        <!-- SECCIÓN 4: SOLICITUDES DE TUTORÍA (Oculta por defecto) -->
        <section id="section-solicitudes" style="display: none;">
            <header>
                <h2>SEGUIMIENTO ACADÉMICO</h2>
                <h1>Solicitudes de tutoría</h1>
                <p>Consulta las solicitudes y sus estados. La aceptación o rechazo la realiza el tutor asignado.</p>
            </header>

            <!--Lista de solicitudes de tutoría (llenado dinámico por JS) --> 
            <div class="card">
                <p id="admin-requests-status" role="status" aria-live="polite">Cargando solicitudes...</p>
                <ul id="lista-solicitudes" class="data-list"></ul>
            </div>
        </section>

        <section id="section-reportes" style="display: none;">
            <header>
                <h2>RESULTADOS DEL SERVICIO</h2>
                <h1>Reportes de tutorías</h1>
                <p>Resumen operativo, evolución reciente y tutores con más sesiones completadas.</p>
            </header>
            <div class="card">
                <p id="admin-reports-status" role="status" aria-live="polite">Cargando reportes...</p>
                <div class="admin-report-grid">
                    <article><span>Usuarios</span><strong id="report-users">—</strong></article>
                    <article><span>Tutores</span><strong id="report-tutors">—</strong></article>
                    <article><span>Solicitudes</span><strong id="report-requests">—</strong></article>
                    <article><span>Pendientes</span><strong id="report-pending">—</strong></article>
                    <article><span>Completadas</span><strong id="report-completed">—</strong></article>
                    <article><span>Promedio de calificación</span><strong id="report-rating">—</strong></article>
                </div>
                <h3>Actividad de los últimos seis meses</h3>
                <div class="admin-report-table-wrap">
                    <table class="admin-report-table">
                        <thead><tr><th>Mes</th><th>Solicitudes</th><th>Completadas</th><th>Calificación media</th></tr></thead>
                        <tbody id="report-monthly"></tbody>
                    </table>
                </div>
                <h3>Tutores destacados</h3>
                <ul id="report-top-tutors" class="data-list"></ul>
            </div>
        </section>

    </main>
</body>
</html>