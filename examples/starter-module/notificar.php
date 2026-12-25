<?php
/**
 * Gancho opcional de notificaciones del módulo (notificar.php).
 * Invocado por el flujo de notificaciones cuando el módulo publica alertas.
 */

if (!function_exists('starter_module_notificar')) {
    /**
     * @return array<int, array<string, mixed>>
     */
    function starter_module_notificar(): array
    {
        return [];
    }
}
