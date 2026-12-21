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
   `attribute_changes`, para spatie/laravel-activitylog v5) y `expires_at` a `personal_access_tokens`
   (Sanctum 3+; sin ella `/api/api-login` falla con error 500). No borra datos.
   - `MAIL_FROM_ADDRESS` debe tener un email válido. Symfony Mailer no envía correos sin remitente
     (SwiftMailer sí lo hacía); si está vacío o es `null`, se usa `MAIL_USERNAME` cuando es un email
     y, si no, `hello@example.com`.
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

- **Breadcrumbs** (tabuna/breadcrumbs 5): `$trail->parent()` pasa los parámetros por nombre.
  Las páginas de editar usuario y cambiar su contraseña daban error 500; ahora se llama
  `parent('admin.auth.user.show', user: $user)`.
- **Anclas en redirecciones**: `route('frontend.user.account', ['#password'])` producía
  `/account?%23password` y no se abría la pestaña. Ahora se usa `route(...).'#password'`.
- **numero-a-letras 4** escribe "MILLÓN"; el monto en letras de los comprobantes se mantiene
  como "MILLON" (igual que en la v3). Las 3.052 cantidades probadas coinciden con master.
- **Deprecaciones de PHP 8.5/8.6** corregidas: `null` en `addslashes()`/`substr()` en 28 vistas,
  `curl_close()` (sin efecto desde PHP 8.0), índice `null` en `EmpresaController`, `deg2rad(null)`
  en `PromotorController` y un parámetro opcional antes de obligatorios en `PersonaController::zkteco_api`.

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

- Rutas de escritura: 160 rutas POST/PUT/PATCH/DELETE ejecutadas en ambas versiones sobre copias
  de la BD. Ninguna regresión, y las 166 tablas quedan iguales después (salvo `migrations`).
- Comandos programados (`CambiarVigencia*`, `comprometerStockTotal`, `inhabilitarModificacion`):
  mismo resultado y mismos datos en master y en la rama.
- Flujos en vivo: login, login fallido, impersonar, logout, recuperar contraseña, JWT
  (`api/auth/me|refresh|logout`), Sanctum (`api-login`, `asistencias`).
- PHPUnit (112 tests, sobre PostgreSQL con el esquema real): 52 pasan en master y los mismos 52 en la rama;
  los demás fallan igual en las dos (factories que no existen).
- 350 páginas con IDs reales (1 y 10) y las 104 páginas del menú en navegador, sin errores de JavaScript
  nuevos. `route:cache`, `config:cache`, `event:cache` y `view:cache` funcionan.
- Registro de deprecaciones activo durante las 638 rutas de lectura: ninguna en el código de la app.

## Problemas que ya existían en master (no son de la migración)

Corregidos en esta rama:

- `api/auth/login` (JWT) daba error 500 porque `AuthController` usaba `auth()` (guard web).
  Ahora usa `auth('api')`; login, me, refresh y logout funcionan, y el token revocado da 401.
- `php artisan route:list` fallaba en Laravel 13: 54 rutas de andamiaje en `routes/frontend/home.php`
  apuntaban a `App\Http\Controllers\XController` (no existen; los controladores están en `Frontend\`).
  Se corrigió el namespace sin cambiar URLs ni nombres. Sus métodos (`index`, `show`, `store`, ...)
  siguen sin existir, así que esas URLs dan error 500 igual que antes. Se quitaron las 6 rutas `tienda.*`
  de `routes/web.php`, que apuntaban a un `TiendaController` inexistente y nadie usaba (ahora dan 404).
- `api/v1/ubigeos` (JSON:API) respondía 401 siempre: no había `UbigeoPolicy` y la ruta no autenticaba.
  Ahora exige token (Sanctum de `/api/api-login` o JWT de `/api/auth/login`), es de solo lectura
  (`GET api/v1/ubigeos` y `GET api/v1/ubigeos/{id}`) y cualquier usuario autenticado puede consultarla.
- Finger Joint Proceso se quedaba en "Procesando": `sp_listar_finger_joint_proceso_paginado` no
  existía en ninguna base ni en el repositorio (llegó con el commit `72aa366e`). Ahora está en
  `database/procedures/` con la firma que ya usa el controlador; hay que crearla en cada base.
- Moneda (`/moneda/all`) no listaba: faltaba `sp_listar_moneda_paginado` (ahora en `database/procedures/`)
  y la vista no cargaba `js/general.js`, donde están `datatablenew()`, `modal()` y `eliminar()`.

Siguen pendientes:

- Las migraciones no se pueden ejecutar desde una base vacía (columna `id_tienda` duplicada,
  `pronto_pagos.periodo`), por eso los tests necesitan `database/schema/pgsql-schema.sql`.
- Los filtros de estado, tipo, activo y verificado de las tablas Livewire están en `query()`, que
  rappasoft nunca llama (ni en v2 ni en v3).
- Modelos que el código usa y no existen (`Agremiado`, `Beneficiario`, `UserUbicacione`, ...).
- Procedimientos que el código llama y no existen en ninguna base ni en el repositorio. Ninguno tiene
  una pantalla que funcione aunque se cree el procedimiento:
  - `sp_listar_area_paginado`: no existe la tabla `areas` (pantalla generada sin terminar).
  - `sp_listar_comprobante_cuota_pago_paginado`: nada llama a `comprobante/listar_credito_pago` y falta
    la vista `frontend.comprobante.modal_credito_pago`. La versión de sigcap usa columnas que aquí no existen.
  - `sp_listar_liquidacion_caja_paginado`: la pantalla carga `js/liquidacionCajaLista.js`, que no existe.
  - `sp_listar_parametro_validacion_paginado`: sin ruta, y el modelo `ParametroValidacion` no existe.
  - Sin uso o heredados de otro sistema: `sp_crud_factura`, `sp_crud_guia`, `sp_crud_comprobante`,
    `sp_crud_caja_ingreso`, `sp_crud_automatico_*`, `sp_listar_prontopago_paginado`,
    `sp_listar_plan_contable_paginado`, `sp_lista_deuda_pendiente`, entre otros.
- Las rutas `/area/*` y `/moneda/*` de `routes/web.php` no exigen sesión: cualquiera puede crear o
  modificar monedas con `/moneda/send`.

## Integración de master (21-12-2026)

Se integraron los commits `293abe3d`, `85fa4664` y `c4c080e2` de master (Cesar): horno, descanso,
almacenes con sede, productos priorizados, requerimiento de dispensación y tipo de cambio.

- Conflicto en `modal_dispensacion_nuevoDispensacion.blade.php`: se mantuvo el `readonly` de master y
  el `?? ''` de la migración.
- Las 3 migraciones nuevas (`estado_priorizado`, `cerrado`, `id_sede`) solo agregan columnas.
- `sp_listar_requerimiento_dispensacion_paginado` tiene un parámetro más; la versión anterior queda
  como sobrecarga en la base y no se usa.
- El tipo de cambio ahora usa la API de Decolecta y necesita `DECOLECTA_API_KEY` en `.env`; sin ella
  responde 500 "No se ha configurado la API Key."

## Verificación del 21-12-2026

Barrido completo comparando master (PHP 7.4, Laravel 8, PG 9.6) con esta rama (PHP 8.6, Laravel 13,
PG 18) sobre copias desechables con los mismos datos: 772 rutas de lectura y 194 de escritura.
Ninguna ruta que funciona en master falla en la rama. Corregido en esta verificación:

- Doble factor (2FA): laragear/two-factor guarda `shared_secret` y `recovery_codes` cifrados, pero
  laraguard los guardaba en texto plano y `recovery_codes` era `json` (no admite el texto cifrado) y
  `shared_secret` `varchar(255)` (el valor cifrado ocupa 256). Activar 2FA daba 500 para cualquier usuario.
  La migración `2026_12_21_000001_encrypt_two_factor_authentications_secrets` pasa ambas columnas a
  `text` y cifra los valores antiguos (reversible).
- Desactivar 2FA daba 500: la regla de validación `totp_code` de laraguard se llama `totp` en laragear.
- `composer audit` encontró 41 avisos de seguridad publicados el 16-12-2026 en Symfony 8.2.1, Guzzle y
  phpseclib; se actualizaron a 8.2.2, 7.19.1 y 4.0.5 (solo parches). `npm audit` sin avisos.
- Avisos `DEPRECATED` de PHP 8.1+ (null en `number_format()` y `htmlspecialchars()`) en
  `lista_pagos_anio`, `modal_productos_nuevoProducto` y `modal_productos_nuevoMantenimientoPrecioProducto`.

## Riesgos residuales

- `round()`, `abs()`, `floor()` y `ceil()` lanzan `TypeError` en PHP 8 si reciben texto no numérico
  (por ejemplo `"1,234.50"`); PHP 7.4 devolvía 0 o el número inicial. Hay 76 llamadas con datos del request.
- Con PostgreSQL 18, las filas con el mismo valor en el `ORDER BY` pueden salir en otro orden.

## No cubierto por las pruebas automáticas

- Las rutas que llaman servicios externos (SUNAT, Starsoft, envío real de correo, Google Vision,
  RENIEC, ZKTeco) y la subida de archivos. Hay que probarlas manualmente en un entorno de prueba.
