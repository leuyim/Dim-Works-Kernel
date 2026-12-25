<?php
/**
 * Vistas (?ext=...) accesibles sin sesión iniciada cuando reqlevel(1) está activo.
 */

if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    'inicio',
];
