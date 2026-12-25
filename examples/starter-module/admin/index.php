<?php
/**
 * Panel administrativo e instalador declarativo de tablas (admin/index.php).
 * Todo esquema se declara exclusivamente mediante table_exists() con utf8mb4.
 */

// Nivel negativo = acceso exclusivo para cuentas administrativas
reqlevel(-1);

table_exists(
    ['dwk_starter_items'],
    [
        'id'          => 'INT UNSIGNED NOT NULL AUTO_INCREMENT',
        'titulo'      => 'VARCHAR(180) NOT NULL',
        'prioridad'   => 'TINYINT UNSIGNED NOT NULL DEFAULT 3',
        'descripcion' => 'TEXT NULL',
        'estado'      => "ENUM('activo','archivado') NOT NULL DEFAULT 'activo'",
        'created_at'  => 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
        'updated_at'  => 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
    ],
    [
        'PRIMARY KEY (`id`)',
        'KEY `idx_estado_prioridad` (`estado`, `prioridad`)',
    ],
    [
        'engine'  => 'InnoDB',
        'charset' => 'utf8mb4',
        'collate' => 'utf8mb4_unicode_ci',
    ]
);

clear_dwk_structure_cache();

$t = require dirname(__DIR__) . '/Lang/es.php';
echo '<div class="dwk-admin-notice">' . htmlspecialchars($t['admin_ready'], ENT_QUOTES, 'UTF-8') . '</div>';
