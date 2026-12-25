<?php
/**
 * DWK Starter Module — Punto de entrada principal (config.php)
 *
 * MIT License — Copia este directorio en modulos/<tu_modulo>/ como base inicial.
 */

if (!defined('DWK_KERNEL') && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

if (!function_exists('bodymodule')) {
    function bodymodule(): void
    {
        global $lang, $ext, $mysqli, $dwk_csp_nonce;

        // 1 = acceso base (respeta public_ext.php); 2+ = miembro; <= 0 = staff/admin
        reqlevel(1);

        $langCode = ($lang === 'en') ? 'en' : 'es';
        $t = require __DIR__ . "/Lang/{$langCode}.php";

        $vista = isset($ext) ? basename((string) $ext) : 'inicio';

        if ($vista === 'ajax_ping') {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => true, 'ts' => time()], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Ejemplo de verificación granular por pantalla y capacidad antes de una vista interna
        if ($vista === 'moderar' && !dwk_can_access('starter_module', 'moderar', 'moderate')) {
            notificacion($t['error_title'], 'Permiso insuficiente para moderar.', 'error');
            return;
        }

        $form = new buildForm($mysqli ?? null);
        $form->id               = 'starter_module_form';
        $form->action           = 'index.php?mod=starter_module&ext=inicio';
        $form->method           = 'POST';
        $form->csrf             = true;
        $form->enforceWhitelist = true;
        $form->cspNonce         = (string) ($dwk_csp_nonce ?? '');

        $form->allowField('titulo');
        $form->allowRichField('descripcion');
        $form->setFieldBounds('prioridad', 1, 5);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = null;
            $clean = $form->validateAndProcess($_POST, $_FILES, $error);

            if ($clean === false) {
                notificacion($t['error_title'], (string) $error, 'error');
            } else {
                // Aquí puedes persistir $clean mediante consultas preparadas mysqli
                notificacion($t['ok_title'], $t['saved_msg'], 'exito');
            }
        }

        echo '<section class="dwk-starter-module">';
        echo '<h1>' . $form->escape($t['title']) . '</h1>';
        echo '<p>' . $form->escape($t['subtitle']) . '</p>';

        $form->open();
        $form->text([
            'name'     => 'titulo',
            'label'    => $t['field_title'],
            'required' => true,
        ]);
        $form->number([
            'name'  => 'prioridad',
            'label' => $t['field_priority'],
            'min'   => 1,
            'max'   => 5,
            'value' => 3,
        ]);
        $form->textarea([
            'name'  => 'descripcion',
            'label' => $t['field_description'],
        ]);
        $form->submit([
            'value' => $t['save'],
        ]);
        $form->close();

        echo '</section>';
    }
}
