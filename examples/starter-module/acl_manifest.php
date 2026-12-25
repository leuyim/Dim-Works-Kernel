<?php
/**
 * Manifiesto declarativo de permisos del módulo (acl_manifest.php).
 */

return [
    'module'      => 'starter_module',
    'label'       => 'Starter Module',
    'permissions' => [
        'ver' => [
            'label'     => 'Consultar vista inicial',
            'min_level' => 1,
        ],
        'crear' => [
            'label'     => 'Enviar registros',
            'min_level' => 1,
        ],
        'administrar' => [
            'label'     => 'Panel administrativo y esquema',
            'min_level' => -1,
        ],
    ],
];
