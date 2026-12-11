# Migración a Laravel 13 / PHP 8.6

Rama `upgrade/laravel-13`. Antes: Laravel 8.83 sobre PHP 7.4 y PostgreSQL 9.6.

## Requisitos del servidor

| Componente | Antes | Ahora |
|---|---|---|
| PHP | 7.4 | **8.4 o superior** (probado con 8.6.0) |
| Extensiones PHP | — | pdo_pgsql, mbstring, intl, gd, zip, bcmath, openssl, fileinfo, curl |
| PostgreSQL | 9.6 | **10 o superior** (Laravel 13 ya no soporta 9.6; probado con 18.7) |
| Node (solo para compilar assets) | 16 | 16 o superior |

## Pasos de despliegue

1. `composer install --no-dev --optimize-autoloader`
2. En `.env`:
   - Agregar `JWT_SECRET` con `php artisan jwt:secret`. **Obligatorio**: tymon/jwt-auth 2.x no
     arranca sin él, y la página de login falla con error 500.
   - Los nombres antiguos (`CACHE_DRIVER`, `FILESYSTEM_DRIVER`, `BROADCAST_DRIVER`) siguen
     funcionando; los nuevos son `CACHE_STORE`, `FILESYSTEM_DISK` y `BROADCAST_CONNECTION`.
3. `php artisan migrate --force`: agrega dos columnas a `activity_log` (`event` y
   `attribute_changes`) que pide spatie/laravel-activitylog v5. No borra datos.
4. `npm ci && npm run prod`. `public/css` no está versionado, así que hay que compilarlo en el servidor.
5. `php artisan optimize:clear` y `php artisan permission:cache-reset` (la caché de
   spatie/permission cambió de formato), y después `php artisan config:cache` y `php artisan view:cache`.
6. Borrar `public/vendor/livewire` si existe en el servidor. Es el JavaScript de Livewire 2 y,
   si queda, las tablas de Livewire 4 no se muestran.

## Cambios de paquetes

| Antes | Ahora | Nota |
|---|---|---|
| laravel/framework 8 | 13.46 | Se mantiene la estructura clásica (`app/Http/Kernel.php`, providers en `config/app.php`) |
| livewire 2 | 4.4 | Componentes siguen en `App\Http\Livewire`; Livewire 4 trae Alpine 3 (se quitó el Alpine 2 del CDN) |
| rappasoft/laravel-livewire-tables 2 | 3.10 | Tema bootstrap-4 |
| darkghosthunter/laraguard 3 | laragear/two-factor 4 | Misma tabla `two_factor_authentications` |
| arcanedev/log-viewer | opcodesio/log-viewer 3 | Ruta `admin/log-viewer`, solo super admin |
| fruitcake/laravel-cors | CORS del framework | |
| jamesmills/laravel-timezone | `App\Support\Timezone` | Ya no detecta la zona horaria por IP al iniciar sesión |
| langleyfoxall/laravel-nist-password-rules | `App\Rules\PasswordRules` | Usa `Password::uncompromised()` de Laravel |
| facade/ignition | spatie/laravel-ignition | |
| maatwebsite/excel 3.1 | 4.0 | `styles()` ahora devuelve `?array` |
| barryvdh/laravel-dompdf 2.2 | 3.1 | |
| google/cloud-vision 1 | 2.4 | Helper `App\Support\GoogleVision` |
| spatie permission 3 / activitylog 3 | 8.6 / 5.1 | |
| nesbot/carbon 2 | 3 | `diffIn*()` ahora devuelve valores con signo y decimales |

## Cambios de comportamiento de PHP 8.4+ / Symfony 7+ que se compensaron

- **Decimales de PostgreSQL** (`double precision`, ~250 columnas de montos): desde PHP 8.4
  PDO los devuelve como `float`, antes como texto. `App\Database\LegacyFloatPostgresConnection`
  los vuelve a convertir en texto con el mismo formato que daba PostgreSQL 9.6. Sin esto,
  los ceros desaparecían de los Excel y los montos del JSON cambiaban de tipo.
- **`echo` en controladores**: Symfony 7 lanza "headers already sent" cuando el controlador
  imprime la respuesta en vez de devolverla. El middleware `CaptureEchoedOutput` (el primero
  del stack global) junta lo impreso y lo envía como cuerpo de la respuesta.
- **Expiración de contraseñas**: `PasswordExpires` calculaba días negativos con Carbon 3 y
  nunca expiraba. Corregido.

Las dos primeras son capas de compatibilidad. Se pueden retirar cuando el código devuelva
respuestas (`return response()->json(...)`) y trabaje con números nativos.

## Verificación hecha

- `php -l` de los 1015 archivos PHP; carga de todas las clases de `app/`; `view:cache` compila todas las vistas.
- Smoke test de 638 rutas GET/POST de lectura: master (PHP 7.4 + PG 9.6) contra la rama (PHP 8.6 + PG 18)
  sobre copias idénticas de la base de datos. Se comparó el estado HTTP, el JSON completo y el texto visible.
- Matriz de permisos: para los 55 usuarios y los 71 permisos (incluidos los comodines), `can()`
  da el mismo resultado en master y en la rama.
- Revisión en navegador: login, panel, tablas Livewire (búsqueda y orden), listados AJAX,
  exportación a Excel (comparada celda por celda con master), PDF y visor de logs.

## No cubierto por las pruebas automáticas

- Rutas que escriben datos (POST/PUT/DELETE de guardado) y las que llaman servicios externos
  (SUNAT, Starsoft, correo, Google Vision, RENIEC). Hay que probarlas manualmente en un entorno de prueba.
- La suite PHPUnit (`tests/`) usa SQLite en memoria; necesita la extensión `pdo_sqlite` para correr.
