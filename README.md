# Dim Works Kernel — Open Docs & Module SDK

[![DWK Core](https://img.shields.io/badge/DWK_Core-v6.0058-0f766e?style=flat-square)](docs/api-core-reference.md)
[![buildForm](https://img.shields.io/badge/buildForm-v6.3.12-2563eb?style=flat-square)](docs/buildform-api.md)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777bb4?style=flat-square)](docs/getting-started-modules.md)
[![Docs Portal](https://img.shields.io/badge/Web_Docs-GitHub_Pages-0284c7?style=flat-square)](https://leuyim.github.io/Dim-Works-Kernel/)
[![Lint & Security Audit](https://github.com/leuyim/Dim-Works-Kernel/actions/workflows/lint.yml/badge.svg)](https://github.com/leuyim/Dim-Works-Kernel/actions/workflows/lint.yml)
[![Docs License](https://img.shields.io/badge/Docs-CC%20BY--NC--ND%204.0-475569?style=flat-square)](LICENSE)
[![SDK & Stubs License](https://img.shields.io/badge/SDK%20%26%20Stubs-MIT-16a34a?style=flat-square)](LICENSE)

Portal oficial de **documentación técnica, contratos de integración, stubs de autocompletado para IDE y módulo base (SDK)** de **Dim Works Kernel (DWK v6.0058)** y **`buildForm` v6.3.12**.

> **Portal Web Navegable:** Consulta esta documentación con buscador y diagramas en línea en **[leuyim.github.io/Dim-Works-Kernel](https://leuyim.github.io/Dim-Works-Kernel/)** *(compatible con dominio propio `docs.dimworks.org` mediante registro DNS `CNAME` hacia `leuyim.github.io`)*.

---

## ¿Qué es Dim Works Kernel (DWK)?

**Dim Works Kernel** es una plataforma PHP 8+ modular de grado empresarial diseñada desde 2007 para construir aplicaciones a medida (ERP/CRM, portales de clientes, control operativo, comercio y soluciones con cumplimiento normativo). Integra nativamente un **WAF multi-capa**, motor de formularios endurecidos **`buildForm`**, control de acceso jerárquico (**RBAC/GPO** por niveles configurables, pantallas `ext` y excepciones por usuario), rutas *stateless* de bajo consumo e integración de IA mediante streaming SSE.

- **¿Necesitas una instancia empresarial, desarrollo a medida o demostración técnica?**  
  Conoce el ecosistema en **[www.dimworks.org](https://www.dimworks.org)** o solicita una evaluación con el equipo de ingeniería en **[Contacto Dim Works](https://www.dimworks.org/cms/index.php?mod=contacto)**.

> **Aviso de Propiedad Intelectual:**  
> El código fuente del núcleo de **Dim Works Kernel**, incluyendo `index.php`, `forms.php`, el motor WAF y los módulos internos `usuarios` y `stats`, es **software propietario (All Rights Reserved)** desarrollado por Dim Works y **no se distribuye en este repositorio**.  
> Este repositorio aloja únicamente la **documentación pública** (`CC BY-NC-ND 4.0`) y el **SDK abierto / IDE Stubs** (`MIT`) para clientes, integradores y auditores.

---

## Arquitectura y Ciclo de Vida de una Petición

```mermaid
flowchart LR
    HTTP["Cliente / PWA / Navegador"] --> WAF["WAF Multi-Capa Nativo"]
    WAF -->|"Bloqueo o Rate Limit"| DENY["HTTP 403 / 429 + Bitacora"]
    WAF -->|"Solicitud valida"| CORE["Nucleo DWK v6.0058"]
    CORE --> ACL["Motor RBAC/GPO, reqlevel y Manifiestos"]
    ACL -->|"stateless_ext.php"| API["Endpoint Ligero / Webhook JSON"]
    ACL -->|"Vista autenticada o public_ext.php"| MOD["Modulo Cliente (bodymodule)"]
    MOD --> BF["buildForm v6.3.12 (CSRF + Whitelist + Bounds)"]
    MOD --> TPL["Plantilla Responsiva (CSP Nonce + notificacion)"]
    API --> RESP["Respuesta HTTP Segura"]
    TPL --> RESP
```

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

Para obtener autocompletado, firmas de parámetros y PHPDoc completo de `buildForm`, variables globales públicas y helpers del Kernel sin tener acceso al código propietario del núcleo:

### Opción A — Con Composer (`--dev`)

Si trabajas en un proyecto con Composer (requiere registro en Packagist o referencia VCS directa al repositorio):

```bash
composer require --dev leuyim/dwk-sdk
```

O apuntando directo a GitHub desde tu `composer.json` de desarrollo:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/leuyim/Dim-Works-Kernel"
        }
    ],
    "require-dev": {
        "leuyim/dwk-sdk": "dev-main"
    }
}
```

> El paquete está configurado **sin autoload de archivos en runtime** para que Composer no cargue `stubs/dwk-ide-stubs.php` sobre una instancia viva de DWK.

### Opción B — Inclusión manual en tu IDE

1. Descarga o referencia [`stubs/dwk-ide-stubs.php`](stubs/dwk-ide-stubs.php) únicamente en la configuración de análisis estático:
   - **VS Code (PHP Intelephense):** agrega la carpeta `stubs/` (o `vendor/leuyim/dwk-sdk/stubs/`) a `intelephense.environment.includePaths`.
   - **PhpStorm:** agrégala en *Settings -> PHP -> Include Path*.
2. **Nunca** hagas `require` ni `include` de `stubs/dwk-ide-stubs.php` en tiempo de ejecución en un sitio DWK real.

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

Desarrollado y mantenido por **[Dim Works](https://www.dimworks.org)** ([www.dimworks.org](https://www.dimworks.org)) · [github.com/leuyim](https://github.com/leuyim)
