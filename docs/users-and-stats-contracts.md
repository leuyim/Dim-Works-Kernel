# Contratos de Integración: Usuarios (`usuarios`) y Analítica (`stats`)

Los módulos **`usuarios`** y **`stats`** forman parte del núcleo propietario de Dim Works Kernel. Aunque su código interno es cerrado, todo módulo de terceros o cliente interactúa con ellos a través de **contratos declarativos y funciones públicas del Kernel**.

---

## 1. Integración con el módulo `usuarios`

### Niveles de usuario y administración

El sistema de autenticación asigna un nivel numérico a cada cuenta:

- **Niveles positivos (`1`, `2`, `3`, …):** Usuarios finales, clientes o miembros con distintos grados de privilegio dentro de la aplicación.
- **Niveles negativos (`-1`, `-2`, …):** Cuentas administrativas. Al invocar `reqlevel(-1)` al inicio de un controlador administrativo (`admin/index.php`), el Kernel garantiza que únicamente sesiones administrativas válidas puedan ejecutarlo.
- **Rutas públicas (`public_ext.php`):** Cualquier vista listada en `modulos/<NombreModulo>/public_ext.php` puede ser servida incluso sin sesión iniciada cuando se utiliza el nivel base `reqlevel(1)` o `reqlevel()`.

### Permisos granulares (`acl_manifest.php`)

Un módulo puede publicar sus capacidades específicas creando un archivo `acl_manifest.php` en su raíz. El módulo de usuarios lo lee automáticamente para presentar controles de permisos por módulo/acción sin modificar el código del núcleo.

```php
<?php
// modulos/mi_modulo/acl_manifest.php
return [
    'module'      => 'mi_modulo',
    'label'       => 'Mi Módulo Empresarial',
    'permissions' => [
        'ver' => [
            'label'     => 'Consultar registros',
            'min_level' => 1,
        ],
        'editar' => [
            'label'     => 'Crear y editar registros',
            'min_level' => 2,
        ],
        'administrar' => [
            'label'     => 'Configuración del módulo',
            'min_level' => -1,
        ],
    ],
];
```

### Redirección segura post-login (`return_to` firmado)

Cuando una ruta privada detecta que el visitante necesita autenticarse y debe regresar a esa misma pantalla tras iniciar sesión, **nunca** construyas redirecciones con parámetros abiertos sin firma. Utiliza las funciones oficiales de retorno firmado del Kernel:

```php
<?php
$rutaActual = 'index.php?mod=mi_modulo&ext=detalle&id=42';
$loginUrl   = dwk_build_login_url_with_return($rutaActual);
```

El Kernel firma la URL de retorno (`dwk_sign_return_to()`) con expiración temporal y el flujo de inicio de sesión la valida automáticamente mediante `dwk_resolve_post_login_url()` antes de redirigir.

### Endpoints sin bloqueo de sesión (`stateless_ext.php`)

Si tu módulo expone webhooks, pings, APIs JSON o endpoints de sondeo concurrente que no requieren modificar variables de sesión PHP, regístralos en `stateless_ext.php`:

```php
<?php
// modulos/mi_modulo/stateless_ext.php
return [
    'webhook',
    'api_status',
];
```

Esto permite que el Kernel identifique la petición con `dwk_is_stateless_request()` y evite bloqueos innecesarios de archivo de sesión entre peticiones simultáneas.

---

## 2. Integración con el módulo `stats`

El módulo `stats` registra visitas, páginas vistas, dispositivos y métricas operativas de forma automática en las rutas navegables del sitio.

### Exclusión de endpoints internos (`stats_exclude.php`)

Las llamadas AJAX, consultas autocompletables, descargas fragmentadas o heartbeats periódicos **no deben inflar las métricas de visitas** ni consumir escritura analítica innecesaria. Para excluirlas de manera declarativa, crea `stats_exclude.php` en la raíz de tu módulo:

```php
<?php
// modulos/mi_modulo/stats_exclude.php
return [
    'ajax_buscar',
    'chunk_upload',
    'heartbeat',
];
```

Cada entrada corresponde al parámetro `ext` de la URL (`index.php?mod=mi_modulo&ext=ajax_buscar`). De esta forma mantienes tus analíticas limpias y el rendimiento de tus endpoints AJAX óptimo sin tocar la configuración global del módulo `stats`.
