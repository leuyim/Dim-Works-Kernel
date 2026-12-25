# Referencia de API Pública del Core (DWK v6.0058)

Esta referencia documenta las firmas públicas oficiales expuestas por **Dim Works Kernel v6.0058** para desarrolladores de módulos y plantillas.

> Para obtener autocompletado e inspección de tipos en VS Code o PhpStorm sin acceso al código propietario del núcleo, utiliza [`stubs/dwk-ide-stubs.php`](../stubs/dwk-ide-stubs.php).

---

## 1. Base de datos y esquemas

### `table_exists(array $table, array $columns, array $keys = [], array $options = []): void`

Declara de forma declarativa e idempotente una tabla y su esquema esperado. El Kernel verifica su existencia y sincroniza columnas, llaves primarias/índices, motor y codificación sin requerir DDL manuales.

- `$table`: Arreglo con el nombre de la tabla (`['mi_tabla']`).
- `$columns`: Arreglo asociativo `'nombre_columna' => 'DEFINICION SQL'`.
- `$keys`: Lista de índices y llaves (`['PRIMARY KEY (`id`)', 'KEY `idx_fecha` (`fecha`)']`).
- `$options`: Opciones de tabla. **Obligatorio incluir** `'engine' => 'InnoDB'`, `'charset' => 'utf8mb4'` y `'collate' => 'utf8mb4_unicode_ci'`.

### `ensure_db_connection(): bool`

Verifica que la conexión activa a MySQL/MariaDB responda correctamente y realiza reconexión automática en tareas de larga duración o procesos en segundo plano. Retorna `true` si la conexión es utilizable.

### `clear_dwk_structure_cache(): void`

Limpia la caché interna de detección de estructura de módulos y tablas. Útil al finalizar la instalación o actualización de un módulo desde su panel administrativo.

---

## 2. Control de acceso y sesión

### `reqlevel($reqlevel = null)`

Aplica la verificación de permisos sobre la vista actual o fragmento protegido.

**Semántica oficial de niveles en DWK:**

| Valor pasado a `reqlevel()` | Significado y comportamiento |
| :--- | :--- |
| `null`, `''` o `1` | Nivel base / visitante: respeta las vistas declaradas en `public_ext.php` (y páginas públicas raíz) y exige sesión válida para rutas protegidas. |
| Enteros `>= 2` (`2`, `3`, …) | Niveles crecientes para usuarios generales / miembros registrados (`$ranks`). Cualquier cuenta de staff (`<= 0`) pasa automáticamente. |
| `0` y negativos (`-1`, `-2`, …, `$adminer`, `$superadminer`) | **Niveles de staff y administración (`$modranks`).** Cuanto más negativo es el número, mayor es la jerarquía exigida. Tanto la cantidad de niveles como el valor de `$adminer` y `$superadminer` son **variables configurables por instancia**. |

> **Nota importante:** En DWK v6.x, **`1`** representa el acceso base/visitante, los enteros **`>= 2`** representan niveles progresivos de miembros y **`0` junto con los negativos** representan roles administrativos (siendo más negativo = mayor autoridad). Como cada instancia puede tener distinta cantidad de roles, evita hardcodear `-6` o `-7` en tus módulos y utiliza siempre `$adminer`, `$superadminer` o `dwk_can_access()`.

#### Patrones prácticos para combinar `reqlevel()` en módulos

```php
<?php
// 1. Módulo mixto con pantallas públicas declaradas en public_ext.php y privadas con sesión
reqlevel(1);

// 2. Exigir usuario registrado (cualquier miembro >= 2 o cualquier cuenta staff <= 0)
reqlevel(2);

// 3. Exigir el nivel superior de usuarios generales configurado dinámicamente en la instancia
global $moderadorK;
reqlevel($moderadorK ?? 2);

// 4. Restringir a cualquier cuenta de staff/administración (niveles 0, -1, -2, ...)
reqlevel(-1);

// 5. Restringir usando los umbrales configurables globales de Administrador o SuperAdministrador
global $adminer, $superadminer;
reqlevel($adminer ?? -1);      // Administrador estándar configurable
reqlevel($superadminer ?? -1); // SuperAdministrador configurable

// 6. Combinación recomendada: filtro base reqlevel() + permiso ACL granular por pantalla/usuario
//    Respeta tanto políticas por rol (GPO) como excepciones directas asignadas a usuarios exactos.
reqlevel(1);
if (!dwk_can_access('mi_modulo', 'views/reportes', 'access')) {
    notificacion('Acceso restringido', 'No tienes acceso asignado a esta pantalla.', 'error');
    return;
}
```

### `dwk_can_access(string $modulo, ?string $ext = '', string $capability = 'access'): bool`

Evalúa el motor ACL completo del Kernel (estado del módulo, `auth_essential`, bypass de SuperAdmin, excepciones individuales por usuario, políticas GPO por rol/nivel, `public_ext.php`, `route_baselines` y nivel base del módulo) y retorna `true` si el usuario activo tiene permiso sobre esa pantalla (`$ext`) y capacidad (`'access'`, `'moderate'` o `'admin'`).

### `dwk_explain_access(string $modulo, ?string $ext = '', string $capability = 'access', ?string $overrideUsername = null, $overrideLevel = null): array`

Ejecuta la misma resolución RSOP que `dwk_can_access()`, pero retorna un arreglo explicativo con `'allowed'` (`bool`), `'source'` (regla ganadora), `'reason'` (motivo legible), `'modulo'`, `'ext'` y `'capability'`. Permite simular acceso pasando `$overrideUsername` y `$overrideLevel`.

### `dwk_level_satisfies($userLevel, $requiredLevel): bool`

Implementa la comparación oficial de niveles DWK (`<= 0` = staff donde más negativo domina; `> 1` = miembro donde mayor entero domina; staff siempre satisface niveles de miembro).

### `dwk_infer_capability_from_level($reqlevel, ?string $mod = null): string`

Infiere la capacidad ACL equivalente (`'access'`, `'moderate'` o `'admin'`) a partir de un nivel numérico heredado y los metadatos del módulo.

### `dwk_module_is_visible_to_member(string $modPath, string $username, $userLevel): bool`

Evalúa si un módulo debe mostrarse al usuario en navegación/menús respetando `visibility_callback` de `acl_manifest.php` y políticas ACL.

### `dwk_is_public_module_route(string $modulo, ?string $ext): bool`

Indica si una pantalla `$ext` del módulo está autorizada como ruta pública en `public_ext.php`.

### `dwk_get_module_manifest(string $modulo, string $manifestFile): array`

Carga de forma segura y cacheada un manifiesto declarativo de módulo (ej. `'acl_manifest.php'`, `'public_ext.php'`, `'stateless_ext.php'`, `'stats_exclude.php'`).

### `dwk_user_can_change_theme(?string $overrideUsername = null, $overrideLevel = null): bool`

Indica si el usuario puede cambiar su plantilla personal o si existe una directiva administrativa por rol/usuario que fuerza un tema específico.

### `dwk_is_stateless_module_route(string $modulo, ?string $ext): bool`

Indica si una combinación `$modulo` / `$ext` está declarada en `stateless_ext.php` como ruta sin estado.

### `dwk_is_stateless_request(): bool`

Evalúa si la solicitud HTTP actual corresponde a una ruta stateless (por ejemplo API, webhook o polling ligero), permitiendo optimizar el manejo de sesión.

### `dwk_sign_return_to(string $targetPath, ?int $expiresTs = null): array`

Genera una firma criptográfica temporal para una URL relativa de retorno tras iniciar sesión. Retorna un arreglo con la ruta validada, expiración y firma lista para parametrizar redirecciones seguras (protegiendo contra ataques de *Open Redirect*).

### `dwk_build_login_url_with_return(string $targetPath): string`

Construye la URL hacia el formulario de inicio de sesión incluyendo los parámetros firmados para regresar automáticamente a `$targetPath` tras autenticarse.

### `dwk_resolve_post_login_url(string $username, $userLevel, ?string $returnToParam = null, ?string $returnExp = null, ?string $returnSig = null): string`

Resuelve la URL final de aterrizaje después de un login exitoso: valida primero la firma de retorno si está presente y autorizada para el usuario, o resuelve la ruta por defecto según su nivel.

---

## 3. Seguridad y utilidades de red

### `dwk_rate_limit_check(string $scopeKey, int $maxFails = 5, int $windowSec = 900, bool $increment = false, bool $reset = false): array`

Evalúa y actualiza límites de intentos por ámbito (`$scopeKey`) para acciones sensibles dentro de módulos (por ejemplo formularios de recuperación, OTP o endpoints específicos).

- `$scopeKey`: Identificador único del ámbito y sujeto (ej. `'otp_verify_' . $userId`).
- `$maxFails`: Máximo de fallos permitidos dentro de la ventana.
- `$windowSec`: Duración de la ventana en segundos.
- `$increment`: Si es `true`, incrementa el contador en esta llamada.
- `$reset`: Si es `true`, reinicia el contador tras una operación válida.
- **Retorno:** `array` con estado de bloqueo, intentos restantes y tiempo de espera si aplica.

### `getRealIP($time = 1800)`

Obtiene la dirección IP real del cliente respetando encabezados de proxy confiables cuando corresponde. El parámetro `$time` controla la ventana de caché/evaluación en segundos según configuración del entorno.

---

## 4. Notificaciones UI y Web Push

### `notificacion(string $titulo, string $mensaje, string $tipo = 'info', ?string $icono = null, int $tiempo = 0, array $acciones = [])`

Encola una notificación visual para la interfaz del usuario. En DWK v6.x utiliza una cola diferida previa al renderizado HTML (`pre-render queue`), evitando contaminar respuestas JSON, descargas binarias, exportaciones PDF o redirecciones HTTP.

- `$tipo`: `'info'`, `'exito'` / `'success'`, `'advertencia'` / `'warning'`, `'error'` / `'danger'`.
- `$icono`: Emoji o clase/markup ligero opcional.
- `$tiempo`: Duración en milisegundos (`0` = persistente hasta interacción).
- `$acciones`: Lista de botones/enlaces de acción asociados al aviso:

```php
notificacion(
    'Confirmación requerida',
    '¿Deseas archivar este elemento?',
    'advertencia',
    null,
    0,
    [
        ['texto' => 'Confirmar', 'accion' => 'confirmarArchivo()', 'clase_css' => 'btn-danger'],
        ['texto' => 'Cancelar',  'tipo' => 'enlace', 'url' => 'index.php?mod=mi_modulo'],
    ]
);
```

### `JSwebpushSuscript(bool $defer = false, bool $required = false)`

Inyecta el script cliente necesario para gestionar la suscripción del navegador a notificaciones Web Push del sitio.

### `savePushCampaign($titulo, $cuerpo, $contenido = '', $url = '', $icono = '', $tipo = 'manual', $fecha_programada = null, $segmento = null, $filtros = null, $categoria = 'general')`

Registra o programa una campaña de notificaciones Web Push usando el motor nativo de mensajería del Kernel. Retorna el identificador de la campaña creada (o booleano de estado según resultado).

---

## 5. Cliente de Inteligencia Artificial (SSE)

### `dwk_ai_v1_chat(string $prompt, array $opts = []): array`

Cliente oficial de inferencia sobre `/v1/chat` con soporte de **Server-Sent Events (`stream: true`)** resistente a timeouts de proxy inverso y reintentos idempotentes.

- `$prompt`: Instrucción principal enviada al modelo.
- `$opts`: Opciones configurables del llamado, entre ellas:
  - `'system'` (`string`): Mensaje de sistema.
  - `'messages'` (`array`): Historial explícito de mensajes si se requiere multi-turno.
  - `'format'` (`string`): Por ejemplo `'json'` para salida estructurada.
  - `'temperature'` (`float`), `'max_tokens'` (`int`), `'think'` (`bool`).
  - `'dedup_key'` (`string`): Llave de deduplicación/sesión para mantener idempotencia entre reintentos.
  - `'tools'` (`array`): Definición opcional de herramientas (`tool_calls`).
- **Retorno:** Arreglo estructurado con el contenido generado, métricas de uso y estado de la respuesta.

---

## 6. Utilidades de layout, geolocalización e internacionalización

### `get_location5(bool $defer = false, bool $required = false)`

Inicializa la detección de geolocalización compatible con políticas de privacidad del navegador e hidrata las variables globales de ubicación cuando están disponibles.

### `jquery($defer = false)` / `jqueryUI($defer = false)`

Cargan las versiones administradas por el Kernel de jQuery y jQuery UI respetando la estrategia de carga diferida del tema.

### `multilng(bool $emitScript = true)`

Gestiona el idioma activo de la sesión y opcionalmente emite el script de soporte multi-idioma en la plantilla.

### `bloque2()`, `bloque3()`, `bloque4()`, `bloque5()`

Renderizan las regiones de bloques configuradas en el sitio (`bloque2` lateral izquierdo, `bloque3` lateral derecho, `bloque4` cabecera, `bloque5` pie de página). Su inclusión es opcional por parte de cada theme.

### `dwk_render_wapred_script(): string` / `dwk_render_unload_script(): string`

Generan las etiquetas `<script>` seguras (compatibles con CSP nonce) para hooks de navegación y descarga controlada de página cuando un módulo o plantilla los requiere explícitamente.

---

## 7. Variables Globales Públicas del Kernel (`config.php` y runtime)

Cuando un módulo o plantilla se ejecuta dentro de Dim Works Kernel, el sitio (`config.php`) y el ciclo de arranque hidratan variables globales compartidas. En módulos y temas deben tratarse estrictamente como **solo lectura** (declarándolas con `global $variable;` dentro de `bodymodule()` o tus funciones).

> **Nota de ortografía exacta:** Algunas variables históricas conservan su nombre literal de compatibilidad en el Kernel (por ejemplo **`$user_currently_loged`** con **una sola `g`** y **`$user_current_ammount_new`** con doble `m`). Úsalas tal como aparecen documentadas aquí.

### 7.1 Sitio, metadatos y enrutamiento

| Variable | Tipo | Descripción |
| :--- | :--- | :--- |
| `$page_url` | `string` | URL base canónica del sitio (incluye barra final `/`). |
| `$page_name` | `string` | Título principal o nombre del sitio configurado. |
| `$dominio` | `string` | Dominio principal del sitio. |
| `$mhome` | `string` | Identificador del módulo configurado como portada (`home`). |
| `$mod` | `?string` | Nombre del módulo activo en la petición actual (`?mod=...`). |
| `$mod_name` | `?string` | Nombre visible del módulo activo para composición de `<title>`. |
| `$ext` | `?string` | Subvista o extensión solicitada dentro del módulo (`?ext=...`). |
| `$descript` | `string` | Descripción SEO meta por defecto del sitio. |
| `$gkeyword` | `string` | Palabras clave SEO meta configuradas en el sitio. |
| `$verify` | `string` | Metatags de verificación de motores de búsqueda configurados. |
| `$contactUrl` | `string` | URL configurada de contacto o soporte del sitio. |
| `$contactInfo` | `string` | Información de contacto pública del sitio. |

### 7.2 Tema y presentación

| Variable | Tipo | Descripción |
| :--- | :--- | :--- |
| `$patheme` | `string` | Carpeta del tema activo para escritorio dentro de `themes/`. |
| `$nametheme` | `string` | Nombre descriptivo del tema de escritorio activo. |
| `$pathememobile` | `string` | Carpeta del tema asignado a dispositivos móviles (cuando aplica). |
| `$namethememobile` | `string` | Nombre descriptivo del tema móvil. |
| `$changetheme` | `mixed` | Bandera que indica si el cambio dinámico de tema está habilitado. |

### 7.3 Sesión del usuario activo (solo lectura en módulos)

| Variable | Tipo | Descripción |
| :--- | :--- | :--- |
| `$user_currently_loged` | `?string` | Identificador de sesión/usuario actualmente autenticado en el contexto DWK. |
| `$user_currently_loged_plain` | `?string` | Nombre o identificador en texto plano del usuario autenticado (cuando hay sesión). |
| `$user_current_level` | `int\|string\|null` | Nivel jerárquico del usuario activo (`1` visitante, `2+` miembros, `0` y negativos = staff/admin). |
| `$user_current_Rank` | `mixed` | Rango o clasificación asociada al perfil del usuario activo. |
| `$user_current_theme` | `?string` | Preferencia de tema asociada al usuario activo (si aplica). |
| `$user_current_ammount_new` | `int\|float\|null` | Contador o acumulado de elementos nuevos asociado al usuario activo. |
| `$ranks` | `array<int, string>` | Catálogo dinámico de niveles de usuarios generales (`2`, `3`, …) configurados en la instancia. |
| `$modranks` | `array<int, string>` | Catálogo dinámico de niveles de staff/administración (`0`, `-1`, `-2`, …) configurados en la instancia. |
| `$moderadorK` / `$moderadorV` | `int\|string\|null` | Llave numérica variable y etiqueta del nivel general superior configurado en `$ranks`. |
| `$adminer` | `int` | Variable configurable por instancia que define el umbral global de Administrador estándar (ej. `-6` por defecto; no hardcodear el literal). |
| `$superadminer` | `int` | Variable configurable por instancia que define el umbral del SuperAdministrador con bypass total (ej. `-7` por defecto; no hardcodear el literal). |
| `DWK_KERNEL` *(constante)* | `bool` | Constante definida por el Kernel al arrancar; úsala para bloquear ejecución HTTP directa en archivos internos de módulos. |

### 7.4 Base de datos, idioma, fecha y geolocalización

| Variable | Tipo | Descripción |
| :--- | :--- | :--- |
| `$mysqli` | `?mysqli` | Instancia activa de conexión `mysqli` provista por el Kernel. |
| `$multilng` | `mixed` | Bandera de activación del modo multi-idioma en el sitio. |
| `$setmultilng` | `mixed` | Configuración de idiomas habilitados en el sitio. |
| `$lang` | `string` | Código del idioma activo de la petición actual (ej. `'es'`, `'en'`). |
| `$date_default_set` | `string` | Zona horaria configurada por defecto para PHP (`date_default_timezone_set`). |
| `$datetime` | `string` | Marca de fecha/hora base normalizada de la petición actual. |
| `$pais` | `?string` | País detectado cuando `get_location5()` o la resolución geográfica está disponible. |
| `$ciudad` | `?string` | Ciudad detectada para el visitante actual (cuando está disponible). |
| `$codigopostal` | `?string` | Código postal detectado (cuando está disponible). |

```php
<?php
// Ejemplo correcto dentro de bodymodule()
global $mysqli, $page_url, $lang, $user_currently_loged_plain, $user_current_level;

reqlevel(1);
$usuario = htmlspecialchars((string) ($user_currently_loged_plain ?? 'Invitado'), ENT_QUOTES, 'UTF-8');
```

---

## 8. Ciclo de Vida de una Petición en DWK

El siguiente diagrama resume el flujo conceptual desde la entrada HTTP hasta el renderizado final o respuesta de API:

```mermaid
flowchart TD
    A["Solicitud HTTP entrante"] --> B["WAF Multi-Capa y Validación Temprana"]
    B -->|"Bloqueada"| Z["Interrupción HTTP + Registro de amenaza"]
    B -->|"Permitida"| C["Configuración del sitio (config.php) + Conexión MySQLi"]
    C --> D{"¿Ruta en stateless_ext.php?"}
    D -->|"Sí"| E["Ejecución ligera sin bloqueo de sesión"]
    D -->|"No"| F["Resolución de sesión, idioma ($lang) y usuario activo"]
    E --> G["Selección de tema ($patheme) o endpoint del módulo"]
    F --> G
    G --> H["Tema invoca bodymodule() del módulo activo"]
    H --> I["Módulo ejecuta reqlevel() y lógica de negocio / buildForm"]
    I --> J["Cola diferida de notificacion() + CSP nonce + Respuesta HTML o JSON"]
```
