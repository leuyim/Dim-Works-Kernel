# Guía de Inicio para Desarrollo de Módulos (DWK v6.0058)

Esta guía describe la arquitectura oficial y las convenciones para construir módulos desacoplados sobre **Dim Works Kernel (DWK v6.0058+)** utilizando PHP 8.0+ y MySQL/MariaDB.

---

## 1. Anatomía de un módulo

Cada módulo reside en su propia carpeta dentro de `modulos/<NombreModulo>/`. El Kernel descubre e integra el módulo mediante archivos convencionales y manifiestos declarativos:

```text
modulos/mi_modulo/
├── config.php            # Punto de entrada del módulo (define bodymodule())
├── notificar.php         # Gancho opcional de notificaciones del módulo
├── acl_manifest.php      # Manifiesto declarativo de permisos granulares (ACL)
├── public_ext.php        # Lista de vistas (?ext=...) accesibles sin sesión
├── stateless_ext.php     # Lista de vistas stateless / API (sin bloqueo de sesión PHP)
├── stats_exclude.php     # Vistas/endpoints excluidos de analítica de visitas
├── Lang/
│   ├── es.php            # Cadenas de idioma en español
│   └── en.php            # Cadenas de idioma en inglés
├── admin/
│   ├── index.php         # Panel administrativo e instalador/migrador de esquema (table_exists)
│   └── nav.php           # Entradas opcionales de navegación administrativa
└── assets/               # Recursos estáticos propios del módulo (CSS, JS, SVG)
```

> Revisa un esqueleto listo para copiar en [`examples/starter-module/`](../examples/starter-module/config.php).

---

## 2. Enrutamiento y punto de entrada (`bodymodule()`)

Las solicitudes hacia un módulo se resuelven a través del punto de entrada del sitio:

- Vista principal del módulo: `index.php?mod=<NombreModulo>`
- Subvista o extensión específica: `index.php?mod=<NombreModulo>&ext=<vista>`

Cuando el tema activo invoca `bodymodule()`, el Kernel delega el renderizado al `config.php` del módulo solicitado. Tu `config.php` debe:

1. Validar el nivel de acceso con [`reqlevel()`](api-core-reference.md#2-control-de-acceso-y-sesión) y/o permisos granulares por pantalla con [`dwk_can_access()`](api-core-reference.md#2-control-de-acceso-y-sesión).
2. Cargar las traducciones del idioma activo (`Lang/es.php`, `Lang/en.php`).
3. Despachar la vista solicitada (`$ext`) usando listas blancas explícitas (nunca `include $_GET['ext']` directo).
4. Registrar notificaciones diferidas con [`notificacion()`](api-core-reference.md#4-notificaciones-ui-y-web-push) antes de redirecciones o respuestas de render.

```php
<?php
// modulos/mi_modulo/config.php
if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

if (!function_exists('bodymodule')) {
    function bodymodule(): void
    {
        global $lang, $ext;

        // 1 = acceso base (respeta public_ext.php); 2+ = miembro registrado; <= 0 = staff/admin
        reqlevel(1);

        $langCode = ($lang === 'en') ? 'en' : 'es';
        $translations = require __DIR__ . "/Lang/{$langCode}.php";

        $vista = isset($ext) ? basename((string) $ext) : 'inicio';
        if ($vista === 'editar' && !dwk_can_access('mi_modulo', 'editar', 'moderate')) {
            notificacion('Sin permiso', 'Requiere permiso de edición.', 'error');
            return;
        }
        if ($vista === 'guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            // Procesar con buildForm
        }

        echo '<h1>' . htmlspecialchars($translations['title'], ENT_QUOTES, 'UTF-8') . '</h1>';
    }
}
```

---

## 3. Manifiestos declarativos del módulo

DWK v6.x utiliza archivos de manifiesto que retornan arreglos PHP puros (protegidos con `defined('DWK_KERNEL')`), evitando acoplar la lógica de seguridad del Kernel con código específico de terceros.

| Archivo | Propósito | Retorno esperado |
| :--- | :--- | :--- |
| `acl_manifest.php` | Declara reglas base por pantalla (`route_baselines`), endpoints por token (`token_endpoints`) y `visibility_callback`. | `array` asociativo con `route_baselines`, `token_endpoints` y/o `visibility_callback`. |
| `public_ext.php` | Declara qué valores de `ext` pueden servirse sin sesión iniciada cuando `reqlevel(1)` evalúa rutas públicas. | `array` indexado de strings (`['inicio', 'views/catalogo']`). |
| `stateless_ext.php` | Declara rutas de API, webhooks o cron/polling que no requieren escritura de sesión PHP ni bloqueos de concurrencia. | `array` indexado de strings (`['api/ping', 'webhook']`). |
| `stats_exclude.php` | Indica qué pantallas, acciones o patrones URI deben omitirse del conteo estadístico. | `array` asociativo con claves `'ext'`, `'actions'` y `'patterns'`. |

Para conocer en detalle cómo interactúan estos manifiestos con los módulos del sistema, consulta [Contratos con Usuarios y Estadísticas](users-and-stats-contracts.md).

---

## 4. Internacionalización (`Lang/` y `multilng()`)

Cada módulo mantiene sus textos en `Lang/<codigo>.php` retornando un arreglo asociativo:

```php
<?php
// modulos/mi_modulo/Lang/es.php
return [
    'title' => 'Mi Módulo',
    'save'  => 'Guardar cambios',
    'saved' => 'Registro guardado correctamente.',
];
```

En el `<head>` del tema, [`multilng()`](api-core-reference.md#6-utilidades-de-layout-geolocalización-e-internacionalización) expone el selector e integración de idioma al usuario final sin que el módulo tenga que reinventarlo.

---

## 5. Esquemas y migraciones con `table_exists()`

En Dim Works Kernel está **estrictamente prohibido** ejecutar sentencias DDL directas (`CREATE` o `ALTER` manuales en SQL) dentro de módulos, controladores o scripts de aplicación.

Toda creación o actualización de tablas del módulo debe declararse en `modulos/<NombreModulo>/admin/index.php` mediante [`table_exists()`](api-core-reference.md#1-base-de-datos-y-esquemas), especificando siempre `InnoDB` y `utf8mb4` / `utf8mb4_unicode_ci` en el cuarto parámetro `$options`:

```php
<?php
// modulos/mi_modulo/admin/index.php
reqlevel(-1); // Acceso exclusivo de administración

table_exists(
    ['dwk_mi_modulo_registros'],
    [
        'id'         => 'INT UNSIGNED NOT NULL AUTO_INCREMENT',
        'titulo'     => 'VARCHAR(180) NOT NULL',
        'estado'     => "ENUM('activo','inactivo') NOT NULL DEFAULT 'activo'",
        'created_at' => 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
    ],
    [
        'PRIMARY KEY (`id`)',
        'KEY `idx_estado` (`estado`)',
    ],
    [
        'engine'  => 'InnoDB',
        'charset' => 'utf8mb4',
        'collate' => 'utf8mb4_unicode_ci',
    ]
);
```

El motor de sincronización del Kernel compara automáticamente columnas, índices, engine y collation contra el esquema real de la base de datos y aplica únicamente los cambios necesarios de forma segura e idempotente. Si necesitas agregar tablas nuevas y limpiar la caché de estructura en caliente tras instalar el módulo, puedes invocar `clear_dwk_structure_cache()`.

---

## 6. Siguientes pasos

- Revisa todas las firmas disponibles del núcleo en la [Referencia de API del Core](api-core-reference.md).
- Aprende a construir y validar formularios seguros con [`buildForm v6.3.12`](buildform-api.md).
- Descarga los [`stubs/dwk-ide-stubs.php`](../stubs/dwk-ide-stubs.php) para obtener autocompletado completo en VS Code o PhpStorm.
