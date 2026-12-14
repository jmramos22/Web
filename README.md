# Tutorías UAS

Aplicación web Laravel/Vite para estudiantes, tutores y administradores, conectada a la API Laravel que vive en el repositorio hermano `api`.

## Requisitos

- Docker Desktop (Windows/macOS) o Docker Engine + Compose plugin (Linux).
- Los directorios `web` y `api` deben estar al mismo nivel:
  ```text
  proyectos/
  ├── web/
  └── api/
  ```

El Compose de este repositorio construye ambos proyectos juntos; no requiere PHP, Composer ni Node instalados en el equipo anfitrión.

## Primer arranque

1. Copia `.env.example` a `.env`:
   ```powershell
   Copy-Item .env.example .env
   ```
2. Edita `.env` antes del primer arranque:
   - Asigna contraseñas largas y únicas a `DB_PASSWORD`, `MONGO_PASSWORD` y `MONGO_ROOT_PASSWORD`.
   - Define `ADMIN_EMAIL` y `ADMIN_PASSWORD` para crear la cuenta administrativa inicial.
   - Las claves de Laravel se generan al iniciar y persisten en volúmenes Docker.
   - Estas variables deben estar en `web/.env`, junto al `docker-compose.yml`; Docker Compose no toma automáticamente las variables de `api/.env`.
3. Desde el directorio `web`, inicia todo el stack:
   ```powershell
   docker compose up --build -d
   ```
   Compose prepara PostgreSQL, ejecuta migraciones y datos del catálogo, y levanta los dos Laravel, Redis, MongoDB, cola y Mailpit.
4. Accede a:
   - Aplicación: `http://localhost:8000`
   - API: `http://localhost:8001`
   - Bandeja de correo de desarrollo: `http://localhost:8025`

Consulta el estado con `docker compose ps` y los registros con `docker compose logs -f api queue`.

Las cuentas nuevas deben verificar su correo institucional antes de iniciar sesión. En desarrollo, abre el mensaje de verificación desde Mailpit. El enlace de recuperación de contraseña también aparecerá ahí.

## Probarlo desde otros dispositivos de la red

Configura en `.env` las URLs accesibles desde esos dispositivos, por ejemplo `http://192.168.1.20:8000` y `http://192.168.1.20:8001` en `PUBLIC_WEB_URL` y `PUBLIC_API_URL`. Deja `APP_BIND_ADDRESS=0.0.0.0`, permite los puertos 8000 y 8001 en el firewall del anfitrión y reinicia los servicios `web`, `api` y `apiserver`.

## Despliegue público con HTTPS

Apunta dos dominios al servidor, define `PUBLIC_WEB_URL` y `PUBLIC_API_URL` con `https://`, configura `WEB_DOMAIN` y `API_DOMAIN`, y usa `APP_BIND_ADDRESS=127.0.0.1`. Inicia el proxy HTTPS incluido:

```powershell
docker compose --profile https up --build -d
```

Caddy solicita y renueva certificados automáticamente si el DNS y los puertos 80/443 del servidor están disponibles. Para enviar correo real, configura las variables SMTP `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` y `MAIL_ENCRYPTION`; no uses Mailpit en producción. Nunca publiques `.env`.

## Comandos habituales

```powershell
docker compose ps
docker compose logs -f
docker compose down
```

`docker compose down` conserva la base de datos. **No uses `docker compose down -v` salvo que quieras eliminar los datos persistidos.**

## Verificación local

Con PHP/Composer y Node instalados:

```powershell
php artisan test --compact
npm run build
```

Las pruebas de API están en el repositorio `api`; desde ahí ejecuta `php artisan test --compact`.
