# Web Application Firewall (WAF) — Arquitectura de Seguridad (DWK v6.x)

Este documento describe de manera conceptual y arquitectónica las capacidades de defensa del **Web Application Firewall (WAF)** integrado nativamente en **Dim Works Kernel v6.x**.

> Por políticas de seguridad operativa, los umbrales numéricos exactos, reglas de expresiones regulares, listas internas de firmas y parámetros de calibración no se publican en este repositorio.

---

## 1. Arquitectura Multi-Capa

### Diseño de Defensa en Profundidad

El WAF opera integrado en el ciclo de entrada de cada petición HTTP antes de alcanzar la lógica de negocio de los módulos, combinando múltiples capas coordinadas:

- **Inspección temprana de solicitud:** Validación de estructura, longitud, codificaciones anidadas y cabeceras antes de inicializar recursos costosos.
- **Análisis contextual:** Evaluación diferenciada según el tipo de parámetro, el contexto de entrada y el comportamiento histórico de la sesión o dirección IP.
- **Evaluación de carga útil y archivos:** Revisión proactiva de cuerpos de solicitud y archivos subidos para bloquear contenido malicioso o tipos MIME inconsistentes.

---

## 2. Vectores de Ataque Cubiertos

| Vector de Amenaza | Cobertura Conceptual |
| :--- | :--- |
| **Inyección SQL (SQLi)** | Defensa contra técnicas de unión, consultas apiladas, manipulación de esquemas, comentarios maliciosos y evasiones mediante codificación múltiple. |
| **Cross-Site Scripting (XSS)** | Mitigación de XSS reflejado, almacenado y DOM; bloqueo de atributos y manejadores de eventos maliciosos, complementado con políticas CSP con *nonce*. |
| **Ejecución Remota y Manipulación de Archivos** | Detección de *wrappers* peligrosos, intentos de ejecución de comandos del sistema, *path traversal* y detección de *web shells* en subidas de archivos. |
| **Abuso Automatizado y Fuerza Bruta** | Control adaptativo de tasa de solicitudes, distinción entre bots legítimos verificados y escáneres automatizados, y protección de endpoints sensibles mediante `dwk_rate_limit_check()`. |
| **Secuestro de Sesión y CSRF** | Integración con tokens CSRF por instancia en `buildForm v6.3.12`, enlaces de retorno firmados criptográficamente y protección contra *Open Redirect*. |

---

## 3. Sistema de Puntuación y Mitigación

El WAF implementa un enfoque progresivo para minimizar falsos positivos sin sacrificar tiempo de respuesta:

1. **Puntuación en tiempo real y acumulativa:** Identifica tanto ataques directos de alta severidad como sondas distribuidas de baja intensidad a lo largo de una ventana temporal.
2. **Modos operativos:**
   - *Modo aprendizaje:* Registra incidencias y telemetría sin interrumpir tráfico legítimo durante despliegues nuevos o ajustes.
   - *Modo producción:* Ejecuta bloqueo inmediato de peticiones críticas y aislamiento progresivo de fuentes maliciosas reincidentes.
3. **Excepciones inteligentes y bots verificados:** Reconoce tráfico de motores de búsqueda y monitoreo autorizados, además de convivir con los manifiestos `stateless_ext.php` y `public_ext.php` de los módulos.

---

## 4. Monitoreo, Trazabilidad y Rendimiento

- **Bitácora de amenazas:** Registro con marca temporal, clasificación de regla activada y contexto mínimo necesario para análisis forense e integración con SIEM.
- **Métricas de latencia:** Procesamiento optimizado con corte temprano (*early exit*) y caché de decisiones repetitivas para mantener el *overhead* al mínimo en cargas empresariales.
- **Buenas prácticas para módulos:** Utiliza siempre [`buildForm v6.3.12`](buildform-api.md) (`allowField()`, `allowRichField()`, `setFieldBounds()`, `validateAndProcess()`) y `dwk_rate_limit_check()` para alinear tus módulos con la postura de seguridad del Kernel.
