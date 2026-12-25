# Estándar Mínimo Universal de Diseño para Plantillas (DWK Theme Baseline Standard v1.1)

Este documento define los requisitos mínimos, principios técnicos y criterios de calidad que deben cumplir todas las plantillas compatibles con **Dim Works Kernel (DWK v6.x)**.

El objetivo del estándar es permitir la creación de diseños variados manteniendo alto rendimiento, compatibilidad multidispositivo, seguridad CSP, escalabilidad técnica e independencia de frameworks. DWK no estandariza herramientas; estandariza calidad, comportamiento y límites técnicos.

---

## 1. Principios Fundamentales

Toda plantilla DWK debe cumplir de forma estricta con los siguientes principios:

- **Agnosticismo tecnológico:** No depende de una librería, framework o proveedor específico.
- **Performance-first:** Diseñada para alto rendimiento y métricas web modernas medibles (Core Web Vitals).
- **Mobile-first:** Diseño planificado y ejecutado desde resoluciones móviles hacia escritorio.
- **Progressive Enhancement:** Funcionalidad base asegurada sin dependencia crítica de JavaScript.
- **Software libre:** Cero dependencias propietarias o de pago obligatorias.
- **Separación de responsabilidades:** El tema es única y exclusivamente una capa de presentación.

---

## 2. Alcance del Theme (Fronteras de Responsabilidad)

### El tema PUEDE y DEBE

- Definir estilos visuales y variables de diseño.
- Estructurar el layout y la retícula.
- Implementar interacciones ligeras de interfaz.
- Adaptarse fluidamente a distintos dispositivos.

### El tema NO PUEDE bajo ninguna circunstancia

- Contener lógica de negocio del Kernel o de módulos.
- Acceder directamente a bases de datos o instanciar conexiones.
- Sobrescribir variables globales del núcleo de DWK.
- Controlar o forzar versiones de dependencias globales del sistema.

---

## 3. Arquitectura Base

La siguiente estructura es recomendada como referencia. Lo obligatorio es la separación conceptual de activos, no la jerarquía exacta de directorios:

```text
/theme-name/
├── assets/
│   ├── css/
│   │   ├── tokens.css
│   │   ├── base.css
│   │   ├── layout.css
│   │   └── components.css
│   ├── js/
│   │   └── main.js
│   └── img/
├── codes.php              # Guía visual obligatoria de elementos HTML5
├── index.php
├── index_home.html        # o index_home.php
└── index_sub.html         # o index_sub.php
```

---

## 4. Estilos y Tokens de Diseño (CSS)

### 4.1 Variables Nativas

Es obligatorio centralizar la identidad visual en la raíz del documento (`:root`) mediante CSS nativo para permitir la manipulación dinámica y la extensión futura a *dark mode* o *high-contrast*:

```css
:root {
    /* === 1. DWK Mandatory Baseline Tokens === */
    --dwk-color-bg: #ffffff;
    --dwk-color-text: #1a1a1a;
    --dwk-color-accent: #c5a059;
    --dwk-font-base: 'Ubuntu', 'Outfit', system-ui, -apple-system, BlinkMacSystemFont;
    --dwk-radius-base: 12px;

    /* === 2. Paleta de Identidad de Marca === */
    --brand-color: #c5a059;
    --brand-hover: #b38f49;
    --brand-active: #9e7d3a;
    --brand-light: #fcfaf2;
    --brand-gradient: linear-gradient(135deg, #c5a059 0%, #b38f49 100%);
    --brand-shadow: rgba(197, 160, 89, 0.3);

    /* === 3. Fuentes Principales y Secundarias === */
    --font-primary: 'Montserrat', sans-serif;
    --font-secondary: 'Outfit', sans-serif;
    --font-monospace: 'Courier New', Courier, monospace;

    /* === 4. Fuentes y Colores para Encabezados (Titles) === */
    --font-h1: var(--font-primary);
    --font-h1-color: var(--text-primary);
    --font-h1-bg: transparent;
    --font-h1-size: 2.25rem;

    --font-h2: var(--font-primary);
    --font-h2-color: var(--text-primary);
    --font-h2-bg: transparent;
    --font-h2-size: 1.75rem;

    --font-h3: var(--font-secondary);
    --font-h3-color: var(--brand-color);
    --font-h3-bg: transparent;
    --font-h3-size: 1.5rem;

    --font-h4: var(--font-secondary);
    --font-h4-color: var(--text-secondary);
    --font-h4-bg: transparent;
    --font-h4-size: 1.25rem;

    --font-h5: var(--font-secondary);
    --font-h5-color: var(--text-primary);
    --font-h5-bg: transparent;
    --font-h5-size: 1rem;

    --font-h6: var(--font-secondary);
    --font-h6-color: var(--text-muted);
    --font-h6-bg: transparent;
    --font-h6-size: 0.875rem;

    /* === 5. Layout Base === */
    --bg-primary: #f8fafc;
    --bg-secondary: #ffffff;
    --bg-sidebar: #2d3540;
    --bg-logo: #1e242b;
    --bg-hover: #f1f5f9;
    --bg-active: #e2e8f0;

    /* === 6. Tipografía General y Textos === */
    --text-primary: #1e293b;
    --text-secondary: #475569;
    --text-muted: #64748b;
    --text-inverse: #ffffff;
    --text-accent: #c5a059;
    --text-disabled: #94a3b8;

    /* === 7. Headers & Footers === */
    --header-bg: var(--bg-secondary);
    --header-text: var(--text-primary);
    --header-border: var(--border-color);
    --footer-bg: var(--bg-sidebar);
    --footer-text: var(--text-inverse);
    --footer-border: rgba(255, 255, 255, 0.05);

    /* === 8. Nav Menus & Megamenus === */
    --font-nav: var(--font-primary);
    --nav-bg: transparent;
    --nav-link: rgba(255, 255, 255, 0.75);
    --nav-link-hover: #ffffff;
    --nav-link-active: var(--brand-color);
    --nav-border: rgba(0, 0, 0, 0.15);
    --megamenu-bg: var(--bg-secondary);
    --megamenu-item-hover: var(--bg-hover);
    --megamenu-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --megamenu-border: var(--border-color);

    /* === 9. Sidebars === */
    --font-sidebar: var(--font-secondary);
    --sidebar-bg: #2d3540;
    --sidebar-text: rgba(255, 255, 255, 0.75);
    --sidebar-link: rgba(255, 255, 255, 0.75);
    --sidebar-link-hover: #ffffff;
    --sidebar-link-active: var(--brand-color);
    --sidebar-border: rgba(0, 0, 0, 0.2);

    /* === 10. Modals === */
    --font-modal: var(--font-primary);
    --modal-bg: var(--bg-secondary);
    --modal-backdrop: rgba(0, 0, 0, 0.5);
    --modal-border: var(--border-color);
    --modal-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    --modal-header-bg: var(--bg-primary);
    --modal-footer-bg: var(--bg-primary);
    --modal-text: var(--text-primary);

    /* === 11. Copyright === */
    --copyright-bg: transparent;
    --copyright-text: rgba(255, 255, 255, 0.55);
    --copyright-border: rgba(0, 0, 0, 0.2);

    /* === 12. Notifications & Alerts === */
    --font-alert: var(--font-secondary);
    --notif-bg: var(--bg-secondary);
    --notif-text: var(--text-primary);
    --notif-border: var(--border-color);
    --alert-success-bg: #ecfdf5;
    --alert-success-text: #047857;
    --alert-success-border: #a7f3d0;
    --alert-danger-bg: #fef2f2;
    --alert-danger-text: #b91c1c;
    --alert-danger-border: #fecaca;
    --alert-warning-bg: #fffbeb;
    --alert-warning-text: #b45309;
    --alert-warning-border: #fde68a;
    --alert-info-bg: #eff6ff;
    --alert-info-text: #1d4ed8;
    --alert-info-border: #bfdbfe;

    /* === 13. Tables === */
    --font-table: var(--font-secondary);
    --table-bg: var(--bg-secondary);
    --table-header-bg: var(--bg-primary);
    --table-header-text: var(--text-muted);
    --table-row-even: var(--bg-primary);
    --table-row-odd: var(--bg-secondary);
    --table-row-hover: var(--bg-hover);
    --table-border: var(--border-color);

    /* === 14. Forms & Inputs (Text, Select, Date, Mail, Number) === */
    --font-form: var(--font-secondary);
    --input-bg: #ffffff;
    --input-text: var(--text-primary);
    --input-border: var(--border-color);
    --input-focus-border: var(--brand-color);
    --input-focus-shadow: 0 0 0 4px rgba(197, 160, 89, 0.15);
    --input-placeholder: var(--text-muted);
    --input-disabled-bg: var(--bg-active);
    --input-disabled-text: var(--text-disabled);
    --input-select-bg: #ffffff;
    --input-date-bg: #ffffff;
    --input-mail-bg: #ffffff;
    --input-number-bg: #ffffff;

    /* === 15. Paginación === */
    --font-pagination: var(--font-primary);
    --pagination-bg: var(--bg-primary);
    --pagination-text: var(--text-secondary);
    --pagination-hover-bg: var(--bg-hover);
    --pagination-hover-text: var(--brand-color);
    --pagination-active-bg: var(--brand-color);
    --pagination-active-text: var(--text-inverse);
    --pagination-border: var(--border-color);

    /* === 16. Logos e Imagotipos === */
    --logo-width: 100%;
    --logo-filter: none;
    --imagotipo-color: var(--brand-color);
    --logo-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

    /* === 17. Bloques, Galerías y Carouseles === */
    --block-bg: var(--bg-secondary);
    --block-padding: 2rem;
    --block-border: var(--border-color);
    --block-radius: var(--radius-card);
    --block-shadow: var(--s-card);

    --gallery-grid-gap: 1.5rem;
    --gallery-item-radius: var(--radius-card);
    --gallery-item-hover-scale: 1.05;
    --gallery-caption-bg: rgba(0, 0, 0, 0.7);
    --gallery-caption-text: #ffffff;

    --carousel-nav-bg: rgba(255, 255, 255, 0.8);
    --carousel-nav-hover-bg: #ffffff;
    --carousel-indicator-bg: rgba(255, 255, 255, 0.4);
    --carousel-indicator-active-bg: var(--brand-color);

    /* === 18. HR (Horizontal Rule) === */
    --hr-border: var(--border-color);
    --hr-margin: 1.75rem 0;

    /* === 19. LI (Lists) === */
    --li-bullet-color: var(--brand-color);
    --li-hover-bg: var(--bg-hover);
    --li-spacing: 0.5em;

    /* === 20. Buttons === */
    --font-btn: var(--font-primary);
    --btn-bg: var(--brand-color);
    --btn-text: var(--text-inverse);
    --btn-hover-bg: var(--brand-hover);
    --btn-active-bg: var(--brand-active);
    --btn-disabled-bg: var(--text-disabled);
    --btn-alt-bg: #475569;
    --btn-alt-text: var(--text-inverse);
    --btn-alt-hover: #334155;

    /* === 21. Links & Hovers === */
    --link-color: var(--brand-color);
    --link-hover-color: var(--brand-hover);
    --link-active-color: var(--brand-active);

    /* === 22. Icons & Emojis === */
    --icon-color: var(--brand-color);
    --icon-hover-color: var(--brand-hover);
    --emoji-size: 1.2rem;
    --emoji-opacity: 0.9;

    /* === 23. Shadows, Borders & Radius === */
    --border-color: #e2e8f0;
    --border-light: #f1f5f9;
    --border-dark: #cbd5e1;
    --border-focus: var(--brand-color);
    --outline-color: rgba(197, 160, 89, 0.2);

    --radius-card: 12px;
    --radius-btn: 50px;
    --radius-input: 8px;
    --radius-small: 4px;

    --s-premium: 0 10px 25px rgba(0, 0, 0, 0.03);
    --s-card: 0 4px 6px rgba(0, 0, 0, 0.05);
    --s-dropdown: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --s-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);

    /* === 24. Navigation & Sidebar specific === */
    --nav-item-bg-hover: rgba(255, 255, 255, 0.05);
    --nav-item-bg-active: rgba(197, 160, 89, 0.15);
    --nav-item-text: rgba(255, 255, 255, 0.75);
    --nav-item-active-text: #ffffff;
}
```

En caso de requerir librerías de terceros, deben referenciarse en las secciones correspondientes de la plantilla sin alterar el flujo de control del Kernel. Para **jQuery**, **jQueryUI**, geolocalización y notificaciones Web Push deben invocarse las [funciones nativas del Kernel](api-core-reference.md) y respetar variables globales provistas como `$page_url`, `$base_url`, `$theme_path`, etc.

### 4.2 Responsividad

- Enfoque exclusivo Mobile-first (`@media (min-width: ...)`).
- Prohibido el uso de JavaScript para manipular o recalcular el layout base.

---

## 5. Frameworks CSS y Librerías

DWK no impone un framework oficial:

- **Nivel 1 (Ideal):** CSS puro, CSS Grid y Flexbox nativo.
- **Nivel 2 (Aceptado):** Frameworks ligeros sin dependencias (Pico.css, Chota).
- **Nivel 3 (Condicionado):** Tailwind CSS o Bootstrap únicamente con CSS purgado y minificado, sin dependencias JS obligatorias para la estructura base.

DWK no exige herramientas de compilación (`Node.js`, `npm`, *bundlers*); su uso queda a criterio del autor del tema.

---

## 6. Recursos Multimedia y Fuentes

### 6.1 Tipografía

- Prioridad a fuentes del sistema (`system-ui`).
- Toda fuente externa debe usar `font-display: swap;` y evitar bloqueos visuales (FOUT prolongado).

### 6.2 Iconografía

- Estándar recomendado: iconos **SVG en línea** (por ejemplo Tabler Icons, Lucide Icons o Remix Icon).
- Evita cargar fuentes de iconos completas cuando un icono puede insertarse como SVG en el DOM.

---

## 7. JavaScript, Interactividad y CSP Nonce

- Prioridad a Vanilla JS.
- Todo script propio debe cargarse con `defer` o `async`.
- Estrictamente prohibido depender de JavaScript bloqueante para habilitar la navegación básica.
- **Compatibilidad con Content Security Policy (CSP):** Si la plantilla o un módulo embebe scripts en línea cuando el servidor envía encabezados CSP con nonce, debe adjuntarse el atributo `nonce` provisto por el Kernel y propagar `$cspNonce` cuando se instancie [`buildForm`](buildform-api.md).

---

## 8. Métricas de Rendimiento (Estándar de Certificación)

| Métrica de Evaluación | Límite / Objetivo Obligatorio |
| :--- | :--- |
| **Lighthouse: Performance** | >= 95 |
| **Lighthouse: Accessibility** | >= 95 |
| **Peso Total de CSS** | <= 150 KB |
| **Peso Total de JS propio** | <= 100 KB |
| **Formatos de Imagen** | WebP, AVIF o SVG nativo |

---

## 9. PWA y Accesibilidad

- **PWA-Ready:** Soporte nativo para `manifest.webmanifest` / `manifest.json` y metadatos `theme-color`. El tema debe funcionar normalmente si el Service Worker no está disponible.
- **Accesibilidad (WCAG AA):** HTML semántico estricto, navegación por teclado en menús principales y contraste de color validado.

---

## 10. Integración con el Kernel

La carga de librerías comunes de administración es inyectada dinámicamente por el Kernel, nunca forzada desde el tema.

---

## 11. Reglas Obligatorias de Renderizado (HEAD y BODY)

Dim Works Kernel define un conjunto de funciones **obligatorias** que forman parte del contrato entre el Kernel y cualquier theme compatible. El tema no debe alterar ni redefinir estas funciones, únicamente invocarlas en los puntos correctos del documento.

### 11.1 Estructura Obligatoria del `<head>`

```php
<title><?php
    if (empty($mod_name)) {
        echo $page_name;
    } else {
        print $page_name . " - " . $mod_name;
    }
?></title>

<base href="<?php print $page_url; ?>themes/<?php print $patheme; ?>/" />
<meta name="description" content="<?php print $descript; ?>" />
<meta name="keywords" content="<?php print $gkeyword; ?>" />

<?php jquery(); ?>
<?php get_location5(); ?>
<?php googleapi(); ?>
<?php print $verify; ?>
<?php setfeeds(); ?>
<?php multilng(); ?>
<?php facebookconnect(); ?>
```

Estas funciones son controladas exclusivamente por el Kernel y no deben reemplazarse ni redefinirse por el tema.

### 11.2 Renderizado Obligatorio del Contenido Principal

Todo theme DWK debe invocar obligatoriamente:

```php
<?php bodymodule(); ?>
```

### 11.3 Bloques Genéricos (Opcionales)

DWK permite el uso de bloques genéricos de composición (`bloque2()`, `bloque3()`, `bloque4()`, `bloque5()`). Son opcionales y el núcleo no depende de su presencia en el tema.

---

## 12. Reglas de Estilización de Elementos HTML/HTML5

Todo template DWK debe estilizar **todos los elementos estándar de HTML y HTML5** (`h1`–`h6`, `p`, `ul`, `ol`, `li`, `form`, `input`, `textarea`, `select`, `button`, `table`, `thead`, `tbody`, `tr`, `td`, `th`, contenedores y etiquetas semánticas) para que los módulos del Kernel hereden una apariencia coherente sin depender únicamente de clases externas.

### 12.1 Archivo de Guía Obligatorio (`codes.php` o `codes.html`)

Cada theme DWK debe incluir un archivo `codes.php` o `codes.html` donde se documente y muestre visualmente:

- Todos los elementos HTML5 estilizados (títulos, listas, formularios, inputs, tablas, alertas).
- Ejemplos de uso correcto e integración de librerías permitidas.
- Comportamientos y **minucias** interactivas del template (`hover`, `focus`, `active`, `disabled`).
- Consistencia visual entre **desktop y mobile**, sin lógica de negocio ni dependencias externas.
