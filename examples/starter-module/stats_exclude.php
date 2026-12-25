<?php
/**
 * Exclusiones analíticas para el módulo stats (stats_exclude.php).
 */

if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

return [
    'ext' => [
        'ajax_ping',
    ],
    'actions' => [
        'heartbeat',
    ],
    'patterns' => [
        'mod=starter_module&ext=ajax_ping',
    ],
];
