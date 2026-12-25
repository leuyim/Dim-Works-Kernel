# Dim Works Kernel — Open Docs & Module SDK

[![DWK Core](https://img.shields.io/badge/DWK_Core-v6.0058-0f766e?style=flat-square)](docs/api-core-reference.md)
[![buildForm](https://img.shields.io/badge/buildForm-v6.3.12-2563eb?style=flat-square)](docs/buildform-api.md)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777bb4?style=flat-square)](docs/getting-started-modules.md)
[![Lint & Security Audit](https://github.com/leuyim/Dim-Works-Kernel/actions/workflows/lint.yml/badge.svg)](https://github.com/leuyim/Dim-Works-Kernel/actions/workflows/lint.yml)
[![Docs License](https://img.shields.io/badge/Docs-CC%20BY--NC--ND%204.0-475569?style=flat-square)](LICENSE)
[![SDK & Stubs License](https://img.shields.io/badge/SDK%20%26%20Stubs-MIT-16a34a?style=flat-square)](LICENSE)

Portal oficial de **documentación técnica, contratos de integración, stubs de autocompletado para IDE y módulo base (SDK)** de **Dim Works Kernel (DWK v6.0058)** y **`buildForm` v6.3.12**.

> **Aviso de Propiedad Intelectual:**  
> El código fuente del núcleo de **Dim Works Kernel**, incluyendo `index.php`, `forms.php`, el motor WAF y los módulos internos `usuarios` y `stats`, es **software propietario (All Rights Reserved)** desarrollado por Dim Works / Oliver Leuyim Angel y **no se distribuye en este repositorio**.  
> Este repositorio aloja únicamente la **documentación pública** (`CC BY-NC-ND 4.0`) y el **SDK abierto / IDE Stubs** (`MIT`) para construir módulos y temas compatibles de forma limpia y segura.

---

## Mapa de Documentación

| Documento | Descripción |
| :--- | :--- |
| [Guía de Inicio para Módulos](docs/getting-started-modules.md) | Anatomía de un módulo (`modulos/<nombre>/`), `bodymodule()`, manifiestos declarativos, `Lang/` y esquemas con `table_exists()`. |
| [Referencia de API del Core (v6.0058)](docs/api-core-reference.md) | Firmas públicas verificadas, control de acceso (`reqlevel`), redirecciones firmadas, `notificacion()`, rate-limit, IA SSE, variables globales públicas y ciclo de vida de una petición. |
| [Guía de `buildForm` v6.3.12](docs/buildform-api.md) | Documentación de caja negra para formularios seguros: CSRF por instancia, `allowField()` / `allowRichField()`, `setFieldBounds()`, carga por bloques y CSP nonce. |
| [Contratos con Usuarios y Estadísticas](docs/users-and-stats-contracts.md) | Cómo integrar permisos ACL (`acl_manifest.php`), vistas públicas (`public_ext.php`), rutas stateless (`stateless_ext.php`) y exclusiones analíticas (`stats_exclude.php`). |
| [Estándar de Plantillas (v1.1)](docs/theme-standard.md) | Reglas de diseño, tokens CSS nativos, hooks obligatorios (`bodymodule()`, `bloque2()`–`bloque5()`), compatibilidad CSP nonce, `codes.php` y métricas Core Web Vitals. |
| [Arquitectura de Seguridad y WAF](docs/security-waf.md) | Visión arquitectónica multi-capa del Web Application Firewall integrado en DWK v6.x y buenas prácticas defensivas en módulos. |

---

## Autocompletado en IDE (VS Code / PhpStorm)

Para obtener autocompletado, firma de parámetros y PHPDoc completo de `buildForm` y las funciones del Kernel sin tener acceso al código propietario del núcleo:

1. Copia o referencia [`stubs/dwk-ide-stubs.php`](stubs/dwk-ide-stubs.php) dentro de la configuración de análisis de tu proyecto:
   - **VS Code (PHP Intelephense):** agrega la ruta de la carpeta `stubs/` a `intelephense.environment.includePaths` o mantén el archivo dentro de `.vscode/stubs/` excluido del despliegue.
   - **PhpStorm:** agrégalo en *Settings -> PHP -> Include Path*.
2. **Nunca** hagas `require` ni `include` de `stubs/dwk-ide-stubs.php` en tiempo de ejecución en un sitio DWK real; es estrictamente un contrato de análisis estático.

---

## Módulo Base (Starter Module)

En [`examples/starter-module/`](examples/starter-module/config.php) encontrarás una plantilla mínima funcional lista para copiar en `modulos/<tu_modulo>/`:

- [`config.php`](examples/starter-module/config.php): punto de entrada `bodymodule()` con `reqlevel()`, `buildForm` con whitelist + CSRF + límites numéricos y notificaciones diferidas.
- [`admin/index.php`](examples/starter-module/admin/index.php): declaración de esquema idempotente usando exclusivamente `table_exists()` con `InnoDB` y `utf8mb4_unicode_ci`.
- Manifiestos declarativos: [`acl_manifest.php`](examples/starter-module/acl_manifest.php), [`public_ext.php`](examples/starter-module/public_ext.php), [`stateless_ext.php`](examples/starter-module/stateless_ext.php) y [`stats_exclude.php`](examples/starter-module/stats_exclude.php).
- Traducciones de ejemplo: [`Lang/es.php`](examples/starter-module/Lang/es.php) y [`Lang/en.php`](examples/starter-module/Lang/en.php).

---

## Requisitos del Entorno DWK v6.x

- **PHP:** `8.0+` (probado en `8.1`, `8.3` y `8.4`)
- **Base de datos:** MySQL `5.7+` / MariaDB `10.3+` con soporte `InnoDB` y `utf8mb4`
- **Extensiones PHP recomendadas:** `mysqli`, `json`, `mbstring`, `gd` / `imagick`, `curl`

---

## Licencia y Mantenimiento

- **Documentación (`README.md`, `docs/`):** [CC BY-NC-ND 4.0](LICENSE)
- **IDE Stubs y Starter Module (`stubs/`, `examples/`):** [MIT License](LICENSE) — uso libre en proyectos de módulos y clientes DWK.
- **Núcleo Dim Works Kernel:** Propietario — *All Rights Reserved*.

Mantenido por [Oliver Leuyim Angel](https://github.com/leuyim) · [dimworks.org](https://dimworks.org)
