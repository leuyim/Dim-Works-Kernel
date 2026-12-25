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
| `null`, `''` o `1` | Nivel base: respeta las vistas públicas declaradas en `public_ext.php` (y `pageroot/*`) y exige al menos nivel de usuario/miembro estándar (`>= 1`) para rutas protegidas. |
| Enteros positivos (`1`, `2`, `3`, …) | Niveles crecientes para usuarios registrados / miembros estándar. |
| Enteros negativos (`-1`, `-2`, …) | **Niveles administrativos.** Solo usuarios autenticados con nivel administrativo igual o superior en jerarquía pueden acceder. |

> **Nota importante:** En versiones heredadas de documentación informal llegó a invertirse el signo de administración. En DWK v6.x, los **números negativos** corresponden siempre a **roles de administración** y los **positivos** a **roles de usuario/miembro**.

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
