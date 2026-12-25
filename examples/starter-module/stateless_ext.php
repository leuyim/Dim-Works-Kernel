<?php
/**
 * Vistas (?ext=...) stateless para APIs o polling sin bloqueo de archivo de sesión PHP.
 */

if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    'ajax_ping',
];
