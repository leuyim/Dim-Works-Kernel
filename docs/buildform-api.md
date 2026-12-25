# Guía Oficial de `buildForm` v6.3.12 (Caja Negra)

`buildForm` es el motor oficial de generación, validación y procesamiento de formularios de **Dim Works Kernel**. La versión **6.3.12** incorpora protección CSRF por instancia de formulario, listas blancas de campos, límites numéricos de servidor, campos ocultos firmados, carga reanudable por bloques (*chunked uploads*) y compatibilidad con Content Security Policy (CSP nonce).

> Esta guía documenta exclusivamente la **API pública** de `buildForm`. El código fuente e implementación criptográfica interna forman parte del núcleo propietario de DWK.

---

## 1. Instanciación y propiedades públicas

```php
<?php
global $mysqli; // Conexión provista por el Kernel (opcional si la inyectas explícitamente)
$form = new buildForm($mysqli ?? null);
$form->action = 'index.php?mod=mi_modulo&ext=guardar';
$form->method = 'POST';
$form->id     = 'form_registro';
$form->csrf   = true;
```

### Propiedades configurables

| Propiedad | Tipo | Valor por defecto | Descripción |
| :--- | :--- | :--- | :--- |
| `$action` | `string` | — | URL destino del atributo `action` del formulario. |
| `$method` | `string` | `'POST'` | Método HTTP (`POST` o `GET`). |
| `$id` | `?string` | `null` | Atributo `id` único del formulario (también identifica la instancia CSRF). |
| `$name` | `?string` | `null` | Atributo `name` del formulario. |
| `$validate` | `bool` | — | Activa/desactiva reglas de validación automática. |
| `$database` | `array` | `[]` | Configuración declarativa para persistencia automática (`table`, `where`, etc.). |
| `$html` | `?string` | `null` | Buffer o salida HTML del formulario. |
| `$uploads` | `string` | — | Directorio destino configurado para subida de archivos. |
| `$csrf` | `bool` | `true` | Habilita generación y verificación de token CSRF por instancia. |
| `$lastError` | `?string` | `null` | Último mensaje de error ocurrido durante validación o procesamiento. |
| `$returnBool` | `bool` | `false` | Controla retorno booleano simplificado en operaciones de procesamiento. |
| `$autosave` | `bool` | `false` | Activa autoguardado en cliente si el tema/módulo lo soporta. |
| `$ajaxSubmit` | `bool` | `false` | Habilita envío asíncrono vía AJAX/Fetch. |
| `$loadAssets` | `bool` | `true` | Permite controlar si `buildForm` inyecta sus assets JS/CSS o delega en el tema. |
| `$cspNonce` | `string` | `''` | Nonce de Content Security Policy para scripts inline generados por `buildForm`. |
| `$style` | `?string` | `null` | Estilos en línea o clase auxiliar del contenedor del formulario. |
| `$enctype` | `?string` | `null` | Tipo de codificación (`multipart/form-data`, etc.). |
| `$customValidator` | `callable\|null` | `null` | Callback personalizado previo a persistencia. |
| `$customHandler` | `callable\|null` | `null` | Callback personalizado para manejar datos validados. |
| `$results` | `array` | `[]` | Resultados o registros cargados tras consultar/procesar. |
| `$enforceWhitelist` | `bool` | `false` | Rechaza o ignora cualquier campo entrante no registrado en la lista blanca. |

---

## 2. Seguridad, CSRF y listas blancas de campos

### Tokens CSRF por instancia

- `resolveFormId(): string` — Resuelve el identificador único efectivo de la instancia actual del formulario.
- `generateCsrfToken(): void` — Genera y registra el token CSRF para la instancia actual.
- `getCsrfToken(): string` — Retorna el valor actual del token CSRF.
- `validateCsrfToken(?string $token, ?string $formInstanceId = null): bool` — Verifica validez y pertenencia del token recibido.
- `cleanupCsrfTokens(?string $specificFormId = null): void` — Limpia tokens expirados o consumidos.

### Whitelisting y sanitización de campos

- `allowField(string $fieldName): void` — Permite explícitamente un campo de texto/dato estándar con sanitización segura.
- `allowRawField(string $fieldName): void` — Permite un campo sin recorte agresivo cuando se espera un payload técnico validado posteriormente.
- `allowRichField(string $fieldName): void` — Habilita un campo para contenido HTML enriquecido (por ejemplo editores WYSIWYG como TinyMCE) aplicando filtrado XSS seguro.
- `setFieldBounds(string $fieldName, ?float $min = null, ?float $max = null): void` — Impone límites numéricos en servidor para un campo (independientemente de `min`/`max` en HTML).
- `verifySignature(string $fieldName, $value, ?string $signature): bool` — Verifica la integridad HMAC de un campo firmado emitido previamente por el formulario.
- `escape(?string $value): string` — Escapa salida para HTML seguro (`UTF-8`).
- `getSecure(string $key, $default = null, string $type = 'string', string $method = 'both')` — Lee un parámetro de entrada tipado (`'string'`, `'int'`, `'float'`, `'bool'`, etc.) desde `POST`, `GET` o ambos.
- `clean($string): string` — Limpia una cadena según las reglas internas de saneamiento del formulario.

---

## 3. Construcción del formulario y controles

### Apertura y cierre

- `open(): void` — Imprime/abre la etiqueta `<form>`, inyecta automáticamente el campo CSRF si `$csrf === true` y prepara los atributos de validación.
- `close(): void` — Cierra `</form>` y emite inicializaciones necesarias (respetando `$cspNonce` y `$loadAssets`).

### Controles estándar y HTML5

Todos los controles aceptan un arreglo asociativo `$opt = []` con llaves comunes (`name`, `id`, `label`, `value`, `class`, `placeholder`, `required`, `disabled`, `readonly`, `attributes`, etc.):

- **Texto y secretos:** `text($opt = [])`, `pass($opt = [])`, `password($opt = [])`, `textarea($opt = [])`, `search($opt = [])`.
- **Ocultos:** `hidden($opt = [])`, `secureHidden($opt = [])` *(genera un campo oculto protegido con firma de integridad verificable en servidor)*.
- **Selección y booleanos:** `select($opt = [])`, `checkbox($opt = [])`, `radio($opt = [])`, `iswitch($opt = [])`.
- **Contacto y formato:** `email($opt = [])`, `url($opt = [])`, `tel($opt = [])`, `number($opt = [])`, `range($opt = [])`, `money($opt = [])`, `color($opt = [])`.
- **Fechas y tiempo:** `datet($opt = [])`, `timer($opt = [])`, `datetime($opt = [])`, `week($opt = [])`, `date5($opt = [])`, `time5($opt = [])`, `month($opt = [])`.
- **Especializados:** `signature(array $opt = [])` *(captura de firma manuscrita)*, `upload(array $opt = [])` *(subida de archivos estándar o fragmentada por bloques)*.
- **Botones:** `submit($opt = [])`, `image($opt = [])`, `resetbtn($opt = [])`, `button($opt = [])`.

---

## 4. Procesamiento, validación y carga por bloques (*chunked*)

### Flujo recomendado al recibir un `POST`

```php
<?php
$form = new buildForm($mysqli ?? null);
$form->id = 'perfil_usuario';
$form->enforceWhitelist = true;
$form->allowField('nombre');
$form->allowField('correo');
$form->allowRichField('biografia');
$form->setFieldBounds('edad', 18, 120);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = null;
    $datos = $form->validateAndProcess($_POST, $_FILES, $error);

    if ($datos === false) {
        notificacion('Error de validación', (string) $error, 'error');
    } else {
        // $datos contiene únicamente los campos validados y sanitizados
        notificacion('Guardado', 'Datos procesados correctamente.', 'exito');
    }
}
```

### Métodos disponibles para procesamiento y persistencia

- `validateAndProcess(array $post, array $files = [], &$error = null): array|false` — Valida CSRF, firmas ocultas, listas blancas y límites de campo. Retorna un arreglo asociativo limpio con los datos listos o `false` poblando `$error`.
- `processSubmitted(array $post, array $files = [], &$error = null): bool|string` — Ejecuta el ciclo completo de validación y guardado hacia `$this->database` o `$this->customHandler`.
- `hasEffectiveWhere(): bool` — Verifica que una operación de actualización/consulta disponga de una cláusula `WHERE` válida y no vacía, previniendo escrituras masivas accidentales.
- `checkChunkStatus(string $fileGuid, int $totalChunks = 0): array` — Consulta qué fragmentos ya existen en servidor para reanudar una carga interrumpida.
- `processChunk(array $data, array $file): array` — Valida y ensambla fragmentos subidos por bloques en `upload()`.
- `processBatchUpload(array $staticData, string $fileInputName, string $tableName, array $files): array` — Procesa múltiples archivos asociados a metadatos estáticos.
- `mySQLOpen(): bool`, `mySQLRow(): void`, `mySQLQuery($sql): bool` — Helpers internos de ciclo de lectura/escritura cuando se usa enlace directo con base de datos.
- `saveerror($error): void` — Registra un error en `$lastError` y en los mecanismos de bitácora configurados.
