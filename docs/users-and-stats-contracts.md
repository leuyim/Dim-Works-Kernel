# Contratos de Integración: Usuarios (`usuarios`), Niveles, Pantallas ACL y Analítica (`stats`)

Los módulos **`usuarios`** y **`stats`** forman parte del núcleo propietario de Dim Works Kernel. Todo módulo de terceros o cliente interactúa con el sistema de seguridad y analítica mediante **niveles jerárquicos (`userlevels`), pantallas (`ext`), capacidades ACL, funciones públicas del Kernel y manifiestos declarativos**.

---

## 1. Guarda de ejecución directa (`DWK_KERNEL`)

Todo archivo PHP de manifiesto o vista interna de un módulo debe protegerse contra ejecución directa por URL mediante la constante `DWK_KERNEL` (definida por el Kernel al inicializar):

```php
<?php
if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}
```

---

## 2. Sistema de niveles (`userlevels`) y rangos (`$ranks` / `$modranks`)

DWK gestiona la jerarquía de acceso con una escala numérica dividida en visitantes, miembros y staff administrativo:

| Rango numérico | Grupo / Variable global | Comportamiento en el Kernel |
| :--- | :--- | :--- |
| `1` *(o `null` / `''`)* | Visitante / Acceso base | Nivel abierto por defecto para invitados y rutas públicas. |
| `2`, `3`, `4`, … | Usuarios generales (`$ranks`) | Niveles progresivos de miembros registrados. `$moderadorK` / `$moderadorV` señalan el nivel superior dentro de usuarios generales. |
| `0`, `-1`, `-2`, … | Staff / Administración (`$modranks`) | **Cuanto más negativo es el número, mayor es la jerarquía administrativa.** La cantidad de niveles se configura libremente por instancia. |
| `$adminer` *(variable global)* | Umbral administrativo global | Variable configurable por instancia (ej. `-6` por defecto, o `-3`, `-10`, etc. si la instancia define más o menos niveles de staff). Nivel por defecto exigido para acciones de administración cuando el módulo no define uno propio. |
| `$superadminer` *(variable global)* | SuperAdministrador | Variable configurable por instancia (ej. `-7` por defecto, siempre el extremo más negativo de `$modranks`). Nivel máximo con *bypass* total en `dwk_explain_access()` (`superadmin_bypass`). |

> **Regla de oro para desarrolladores — nunca hardcodear `-6` ni `-7`:**  
> Como cada instalación DWK puede ampliar o reducir libremente la cantidad de niveles en `$ranks` y `$modranks` y reasignar qué número representa a `$adminer`, `$superadminer` o `$moderadorK`, tus módulos **no deben fijar literales mágicos** para validar roles administrativos. Usa siempre las variables globales (`reqlevel($adminer)`, `reqlevel($superadminer)`), los alias simbólicos en `acl_manifest.php` (`'minadmin'`, `'moderadorK'`, `'nivel'`) o la verificación por capacidad con `dwk_can_access()`.

### Regla exacta de comparación (`dwk_level_satisfies()`)

Al evaluar si un `$userLevel` cumple con un `$requiredLevel`:

1. Si `$requiredLevel` es `null`, `''` o `1` → **Permitido para todos** (incluidos visitantes).
2. Si `$requiredLevel <= 0` (nivel de staff/admin) → Requiere que el usuario sea staff (`$userLevel <= 0`) **y** tenga jerarquía igual o más negativa (`$userLevel <= $requiredLevel`).
3. Si `$requiredLevel > 1` (nivel de miembro) → Cualquier cuenta de staff (`$userLevel <= 0`) pasa automáticamente; un usuario general pasa si `$userLevel >= $requiredLevel`.

---

## 3. Niveles asignados por módulo

En el gestor de módulos de administración, cada módulo registrado dispone de configuración base independiente:

- **Estado activo/inactivo:** Si un módulo está desactivado en el sistema, cualquier evaluación con `dwk_can_access()` o `dwk_explain_access()` retorna denegado (`module_inactive`).
- **Nivel base de entrada (`nivel`):** Nivel mínimo exigido para entrar al módulo cuando no existe una regla más específica ni ruta pública en `public_ext.php`.
- **Nivel de edición/moderación:** Umbral utilizado para inferir capacidades de moderación sobre contenido del módulo.
- **Nivel administrativo mínimo (`minadmin`):** Umbral que protege el área administrativa (`admin/*`) y las acciones de configuración del módulo.

---

## 4. Control por Pantallas (`ext`), Capacidades y Políticas ACL

El motor ACL de DWK permite controlar el acceso por **módulo**, **pantalla (`ext`)**, **capacidad** y **sujeto** (usuario individual o grupo/rol por nivel).

### Pantallas (`ext`) soportadas

- `*`: Aplica a todas las pantallas del módulo.
- `index`: Pantalla principal del módulo (cuando no se especifica `?ext=`).
- `admin/*`: Todas las vistas dentro de `modulos/<modulo>/admin/`.
- `subcarpeta/*`: Comodín por subdirectorio (ej. `views/*`, `api/*`).
- Ruta exacta normalizada: por ejemplo `admin/reportes` o `views/detalle`.

### Capacidades oficiales

| Capacidad | Significado habitual |
| :--- | :--- |
| `'access'` | Ver / entrar a la pantalla o módulo. |
| `'moderate'` | Editar o moderar registros dentro del módulo. |
| `'admin'` | Administrar ajustes, catálogos o panel administrativo del módulo. |
| `'all'` | Comodín utilizado en políticas administrativas para cubrir todas las capacidades. |

### Asignación directa por usuario exacto vs. políticas por rol (GPO)

Además de los niveles jerárquicos globales (`userlevels`), el panel administrativo de accesos permite asignar reglas configurables sobre un **módulo completo (`*`)**, una **pantalla puntual (`ext`)** o una **capacidad (`access`, `moderate`, `admin`, `all`)** en dos modalidades independientes:

1. **Políticas por Rol / Nivel (GPO):** Aplican de forma colectiva a todas las cuentas que comparten un puesto o nivel numérico en `$ranks` / `$modranks`.
2. **Excepción directa por Usuario Exacto:** Permite otorgar (`Allow`) o denegar (`Deny`) acceso directo a una **cuenta específica por su `username`**, sin tener que cambiar su nivel global ni crear un rol adicional.
   - *Ejemplo de concesión directa:* Un usuario estándar con nivel `2` puede recibir permiso directo `Allow` únicamente sobre `mod=reportes&ext=views/exportar` (o sobre todo el módulo `*`) sin elevarle el nivel en el resto del sistema.
   - *Ejemplo de restricción directa:* Dentro de un grupo administrativo permitido por GPO, se puede bloquear (`Deny`) una pantalla específica a un usuario concreto; al tener precedencia sobre la regla de rol (paso 4 vs. paso 5 del RSOP), prevalece la excepción individual.

Cuando tu módulo consulta `dwk_can_access($modulo, $ext, $capability)` o `dwk_explain_access(...)`, respeta automáticamente tanto las políticas por rol como las asignaciones directas por usuario exacto configuradas en administración.

### Orden de precedencia (RSOP — `dwk_explain_access()`)

Cuando el Kernel evalúa acceso mediante `dwk_can_access($modulo, $ext, $capability)` o `dwk_explain_access(...)`, aplica estrictamente esta precedencia:

1. **Páginas públicas raíz / estado del módulo:** Si el módulo está inactivo (`module_inactive`) → **Denegado**.
2. **Endpoints esenciales de autenticación** (`auth_essential` en `acl_manifest.php`) → **Permitido**.
3. **SuperAdministrador** (`$userLevel <= $superadminer`) → **Permitido** (`superadmin_bypass`).
4. **Excepción individual por usuario** (`user_allow` / `user_deny`).
5. **Política GPO por rol o nivel** (`level_allow` / `level_deny`). *Regla de desempate:* ante reglas del mismo nivel de especificidad en conflicto, **siempre gana Denegar**.
6. **Rutas públicas declaradas** en `public_ext.php` (`public_route`).
7. **Regla por pantalla del manifiesto (`route_baselines`) y nivel base del módulo** (`module_baseline`).

### Verificación dentro de tu módulo

```php
<?php
// Guard clásico de entrada o subvista según nivel:
reqlevel(2); // Exige al menos nivel 2 (o cualquier cuenta staff <= 0)

// Verificación granular por pantalla y capacidad:
if (!dwk_can_access('mi_modulo', 'admin/config', 'admin')) {
    notificacion('Acceso denegado', 'No tienes permiso administrativo sobre esta pantalla.', 'error');
    return;
}

// Diagnóstico detallado (útil en paneles o trazas de permisos):
$detalle = dwk_explain_access('mi_modulo', 'views/reporte', 'moderate');
if (empty($detalle['allowed'])) {
    // $detalle['source'] y $detalle['reason'] explican qué regla decidió el acceso
}
```

---

## 5. Formato real de `acl_manifest.php`

El archivo `modulos/<NombreModulo>/acl_manifest.php` retorna un arreglo asociativo declarativo reconocido por el Kernel y el panel de control de accesos:

```php
<?php
if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    // Rutas de API autenticadas por token propio (sin depender de cookie de sesión)
    'token_endpoints' => [
        'api/webhook',
        'api/sync',
    ],

    // Reglas base por patrón de pantalla (ext):
    // Acepta enteros (ej. -1, 2) o alias simbólicos ('minadmin', 'moderadorK', 'nivel')
    'route_baselines' => [
        'admin/*'       => 'minadmin',
        'views/editar'  => 'moderadorK',
        'views/miembro' => 2,
    ],

    // Callback opcional para decidir si el módulo aparece visible en el menú de miembros
    'visibility_callback' => function (string $username, int $userLevel, string $modPath): bool {
        if ($userLevel < 0) {
            return true; // Staff siempre ve el módulo
        }
        return $userLevel >= 2;
    },
];
```

> La clave `'auth_essential'` está reservada únicamente para flujos esenciales de inicio/cierre de sesión y recuperación de cuenta del módulo de usuarios.

---

## 6. Tema por rol, retorno firmado y `stateless_ext.php`

- **Política de tema personal:** Antes de permitir al usuario cambiar plantilla desde un módulo, consulta `dwk_user_can_change_theme()` para respetar directivas forzadas por rol o usuario.
- **Redirección post-login segura (`return_to` firmado):** Utiliza `dwk_build_login_url_with_return($targetPath)` y `dwk_resolve_post_login_url(...)` para regresar al usuario exactamente a la pantalla privada solicitada evitando ataques de *Open Redirect*.
- **Vistas públicas (`public_ext.php`):** Lista de valores de `ext` permitidos a visitantes sin sesión cuando `reqlevel(1)` o `reqlevel()` está activo:

```php
<?php
if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    'inicio',
    'views/catalogo_publico',
];
```

- **Endpoints sin bloqueo de sesión (`stateless_ext.php`):** Lista de valores de `ext` para webhooks o sondeo ligero que no bloquean la sesión PHP (`dwk_is_stateless_request()`).

---

## 7. Integración con el módulo `stats` (`stats_exclude.php`)

Para evitar que endpoints AJAX, descargas o procesos internos distorsionen las estadísticas de tráfico en `stats`, crea `modulos/<NombreModulo>/stats_exclude.php` usando la estructura asociativa oficial (`ext`, `actions` y `patterns`):

```php
<?php
if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    // Subvistas (?ext=...) excluidas por coincidencia exacta
    'ext' => [
        'api/ping',
        'ajax_buscar',
        'cronjob',
    ],
    // Acciones (?action=... o subacciones) excluidas
    'actions' => [
        'exportar_csv',
        'heartbeat',
    ],
    // Subcadenas en la URI/query excluidas
    'patterns' => [
        'mod=mi_modulo&ext=api/',
        '&export=xlsx',
    ],
];
```
