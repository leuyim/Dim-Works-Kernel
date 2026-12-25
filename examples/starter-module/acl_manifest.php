<?php
/**
 * Manifiesto declarativo de permisos y visibilidad del módulo (acl_manifest.php).
 */

if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    // Endpoints API autenticados con token propio (opcional)
    'token_endpoints' => [
        'ajax_ping',
    ],

    // Reglas base por pantalla (?ext=): enteros (-1, 2) o alias ('minadmin', 'moderadorK', 'nivel')
    'route_baselines' => [
        'admin/*' => 'minadmin',
    ],

    // Controla si el módulo aparece visible en listados/menús de miembros
    'visibility_callback' => function (string $username, int $userLevel, string $modPath): bool {
        if ($userLevel <= 0) {
            return true; // Cuentas staff siempre lo ven
        }
        return $userLevel >= 2;
    },
];
