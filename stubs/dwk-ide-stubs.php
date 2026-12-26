<?php
/**
 * Dim Works Kernel (DWK v6.0058) & buildForm (v6.3.12) — IDE Autocomplete Stubs
 *
 * MIT License — Copyright (c) Dim Works (https://www.dimworks.org)
 *
 * IMPORTANT:
 * This file contains ONLY empty public signatures and PHPDoc contracts for IDE
 * static analysis and autocompletion (VS Code Intelephense, PhpStorm, PHPStan).
 * NEVER include or require this file at runtime on a DWK production/staging site.
 */

// ---------------------------------------------------------------------------
// Public Kernel & Site Global Variables (Read-Only in Modules & Themes)
// ---------------------------------------------------------------------------

/** @var string Canonical site base URL (with trailing slash). */
$page_url = '';
/** @var string Configured site title / name. */
$page_name = '';
/** @var string Primary site domain. */
$dominio = '';
/** @var string Default home module identifier. */
$mhome = '';
/** @var string|null Active requested module slug (?mod=...). */
$mod = null;
/** @var string|null Display name of the active module. */
$mod_name = null;
/** @var string|null Active requested module sub-view (?ext=...). */
$ext = null;
/** @var string Default meta description. */
$descript = '';
/** @var string Default meta keywords. */
$gkeyword = '';
/** @var string Search engine verification tags. */
$verify = '';
/** @var string Public contact URL. */
$contactUrl = '';
/** @var string Public contact information. */
$contactInfo = '';

/** @var string Active desktop theme directory under themes/. */
$patheme = '';
/** @var string Active desktop theme display name. */
$nametheme = '';
/** @var string Active mobile theme directory under themes/. */
$pathememobile = '';
/** @var string Active mobile theme display name. */
$namethememobile = '';
/** @var mixed Theme switcher availability flag. */
$changetheme = false;

/** @var string|null Active authenticated session user identifier (exact spelling: single 'g'). */
$user_currently_loged = null;
/** @var string|null Active authenticated user plain identifier/name. */
$user_currently_loged_plain = null;
/** @var int|string|null Active user access level (1 = guest, 2+ = member, <= 0 = staff/admin). */
$user_current_level = null;
/** @var mixed Active user rank metadata. */
$user_current_Rank = null;
/** @var string|null User-preferred theme override. */
$user_current_theme = null;
/** @var int|float|null New items counter/amount associated with the active user. */
$user_current_ammount_new = null;
/** @var array<int, string> Registered general member rank labels keyed by positive level (2+). */
$ranks = [];
/** @var array<int, string> Registered staff/admin rank labels keyed by zero/negative level (0, -1, ...). */
$modranks = [];
/** @var int|string|null Highest general user rank key in $ranks. */
$moderadorK = null;
/** @var string|null Label of the highest general user rank in $ranks. */
$moderadorV = null;
/** @var int Configurable per-instance administrative level threshold (default -6; never hardcode literals). */
$adminer = -6;
/** @var int Configurable per-instance super-administrator level threshold with full bypass (default -7; never hardcode literals). */
$superadminer = -7;

if (!defined('DWK_KERNEL')) {
    define('DWK_KERNEL', true);
}

/** @var mysqli|null Active Kernel MySQLi connection. */
$mysqli = null;
/** @var mixed Multi-language feature toggle. */
$multilng = false;
/** @var mixed Enabled languages configuration. */
$setmultilng = null;
/** @var string Active request language code (e.g. 'es', 'en'). */
$lang = 'es';
/** @var string Configured default PHP timezone. */
$date_default_set = 'UTC';
/** @var string Normalized request datetime string. */
$datetime = '';
/** @var string|null Detected visitor country (when available). */
$pais = null;
/** @var string|null Detected visitor city (when available). */
$ciudad = null;
/** @var string|null Detected visitor postal code (when available). */
$codigopostal = null;

// ---------------------------------------------------------------------------
// Database & Schema Lifecycle (DWK v6.0058)
// ---------------------------------------------------------------------------

/**
 * Declares and synchronizes a table schema idempotently (engine, charset, collate, columns, indexes).
 * Always pass 'engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collate' => 'utf8mb4_unicode_ci' in $options.
 *
 * @param array<int, string> $table   Single-element array with the table name, e.g. ['my_table'].
 * @param array<string, string> $columns Associative map of column => SQL column definition.
 * @param array<int, string> $keys    List of keys/indexes, e.g. ['PRIMARY KEY (`id`)'].
 * @param array<string, string> $options Table options (engine, charset, collate).
 */
function table_exists(array $table, array $columns, array $keys = [], array $options = []): void
{
}

/**
 * Verifies database connectivity and attempts safe reconnection for long-running jobs.
 */
function ensure_db_connection(): bool
{
    return true;
}

/**
 * Clears cached DWK module/table structure discovery metadata.
 */
function clear_dwk_structure_cache(): void
{
}

// ---------------------------------------------------------------------------
// Access Control, Sessions & Signed Post-Login Routing
// ---------------------------------------------------------------------------

/**
 * Enforces access level for the current module view.
 *
 * Semantics:
 * - null / '' / 1: Base / visitor access (respects public_ext.php and public root pages).
 * - Integers >= 2 (2, 3, ...): Standard member/user levels ($ranks); any staff (<= 0) passes automatically.
 * - Zero & negative integers (0, -1, -2, ..., $adminer, $superadminer): Staff / admin levels ($modranks); more negative = higher authority.
 *
 * @param int|string|null $reqlevel
 * @return mixed
 */
function reqlevel($reqlevel = null)
{
    return true;
}

/**
 * Loads and caches a declarative manifest file from a module directory.
 *
 * @return array<int|string, mixed>
 */
function dwk_get_module_manifest(string $modulo, string $manifestFile): array
{
    return [];
}

/**
 * Checks whether a module/extension pair is marked public via public_ext.php.
 */
function dwk_is_public_module_route(string $modulo, ?string $ext): bool
{
    return false;
}

/**
 * Evaluates DWK hierarchical level satisfaction (staff <= 0, members >= 2, guest = 1).
 *
 * @param int|string|null $userLevel
 * @param int|string|null $requiredLevel
 */
function dwk_level_satisfies($userLevel, $requiredLevel): bool
{
    return false;
}

/**
 * Maps a legacy numeric level requirement to an ACL capability ('access', 'moderate', 'admin').
 *
 * @param int|string|null $reqlevel
 */
function dwk_infer_capability_from_level($reqlevel, ?string $mod = null): string
{
    return 'access';
}

/**
 * Evaluates whether a module should be visible to a member (visibility_callback + ACL).
 *
 * @param int|string|null $userLevel
 */
function dwk_module_is_visible_to_member(string $modPath, string $username, $userLevel): bool
{
    return false;
}

/**
 * Evaluates full RSOP ACL access with structured diagnostic metadata ('allowed', 'source', 'reason').
 *
 * @param int|string|null $overrideLevel
 * @return array<string, mixed>
 */
function dwk_explain_access(
    string $modulo,
    ?string $ext = '',
    string $capability = 'access',
    ?string $overrideUsername = null,
    $overrideLevel = null
): array {
    return [];
}

/**
 * Checks whether the active session has ACL permission for a module screen ($ext) and capability.
 */
function dwk_can_access(string $modulo, ?string $ext = '', string $capability = 'access'): bool
{
    return false;
}

/**
 * Checks whether a user is allowed to switch themes or is restricted by role/user theme policy.
 *
 * @param int|string|null $overrideLevel
 */
function dwk_user_can_change_theme(?string $overrideUsername = null, $overrideLevel = null): bool
{
    return false;
}

/**
 * Checks whether a module/extension pair is marked stateless via stateless_ext.php.
 */
function dwk_is_stateless_module_route(string $modulo, ?string $ext): bool
{
    return false;
}

/**
 * Checks whether the current HTTP request targets a stateless module route.
 */
function dwk_is_stateless_request(): bool
{
    return false;
}

/**
 * Generates an expiring cryptographic signature for a relative return_to path.
 *
 * @return array<string, mixed>
 */
function dwk_sign_return_to(string $targetPath, ?int $expiresTs = null): array
{
    return [];
}

/**
 * Builds a login URL carrying a signed return_to target.
 */
function dwk_build_login_url_with_return(string $targetPath): string
{
    return '';
}

/**
 * Resolves the safe post-login destination URL from a signed return_to payload or user level default.
 *
 * @param int|string $userLevel
 */
function dwk_resolve_post_login_url(
    string $username,
    $userLevel,
    ?string $returnToParam = null,
    ?string $returnExp = null,
    ?string $returnSig = null
): string {
    return '';
}

// ---------------------------------------------------------------------------
// Security & Network Helpers
// ---------------------------------------------------------------------------

/**
 * Evaluates and updates scoped rate-limit counters.
 *
 * @return array<string, mixed>
 */
function dwk_rate_limit_check(
    string $scopeKey,
    int $maxFails = 5,
    int $windowSec = 900,
    bool $increment = false,
    bool $reset = false
): array {
    return [];
}

/**
 * Resolves the client IP address respecting trusted proxy configuration.
 *
 * @param int $time Evaluation/cache window in seconds.
 * @return string
 */
function getRealIP($time = 1800)
{
    return '0.0.0.0';
}

// ---------------------------------------------------------------------------
// UI Notifications & Web Push
// ---------------------------------------------------------------------------

/**
 * Queues a UI notification (deferred pre-render queue protects PDF/JSON/redirect responses).
 *
 * @param string $tipo info|exito|success|advertencia|warning|error|danger
 * @param array<int, array<string, mixed>> $acciones
 * @return void
 */
function notificacion(
    string $titulo,
    string $mensaje,
    string $tipo = 'info',
    ?string $icono = null,
    int $tiempo = 0,
    array $acciones = []
) {
}

/**
 * Emits or defers the browser Web Push subscription helper script.
 *
 * @return void
 */
function JSwebpushSuscript(bool $defer = false, bool $required = false)
{
}

/**
 * Registers or schedules a Web Push notification campaign.
 *
 * @param string $titulo
 * @param string $cuerpo
 * @param string $contenido
 * @param string $url
 * @param string $icono
 * @param string $tipo
 * @param string|null $fecha_programada
 * @param string|null $segmento
 * @param string|array<string, mixed>|null $filtros
 * @param string $categoria
 * @return mixed
 */
function savePushCampaign(
    $titulo,
    $cuerpo,
    $contenido = '',
    $url = '',
    $icono = '',
    $tipo = 'manual',
    $fecha_programada = null,
    $segmento = null,
    $filtros = null,
    $categoria = 'general'
) {
    return null;
}

// ---------------------------------------------------------------------------
// AI Client (Persistent SSE)
// ---------------------------------------------------------------------------

/**
 * Executes a prompt against the configured AI chat gateway over persistent SSE.
 *
 * @param array<string, mixed> $opts
 * @return array<string, mixed>
 */
function dwk_ai_v1_chat(string $prompt, array $opts = []): array
{
    return [];
}

// ---------------------------------------------------------------------------
// Theme, Layout, Geolocation & i18n Helpers
// ---------------------------------------------------------------------------

/**
 * Initializes privacy-aware geolocation scripts and hydrates location globals.
 *
 * @return void
 */
function get_location5(bool $defer = false, bool $required = false)
{
}

/**
 * Loads Kernel-managed jQuery assets.
 *
 * @param bool $defer
 * @return void
 */
function jquery($defer = false)
{
}

/**
 * Loads Kernel-managed jQuery UI assets.
 *
 * @param bool $defer
 * @return void
 */
function jqueryUI($defer = false)
{
}

/**
 * Handles active site language and optionally emits language helper scripts.
 *
 * @return mixed
 */
function multilng(bool $emitScript = true)
{
    return null;
}

/**
 * Renders optional left sidebar block region.
 */
function bloque2(): void
{
}

/**
 * Renders optional right sidebar block region.
 */
function bloque3(): void
{
}

/**
 * Renders optional header block region.
 */
function bloque4(): void
{
}

/**
 * Renders optional footer block region.
 */
function bloque5(): void
{
}

/**
 * Renders CSP-compatible navigation/redirect helper script markup.
 */
function dwk_render_wapred_script(): string
{
    return '';
}

/**
 * Renders CSP-compatible unload lifecycle script markup.
 */
function dwk_render_unload_script(): string
{
    return '';
}

// ---------------------------------------------------------------------------
// buildForm v6.3.12 Public API Stub
// ---------------------------------------------------------------------------

/**
 * Official DWK form builder, validator, CSRF guard, and chunked upload handler (v6.3.12).
 */
class buildForm
{
    public string $action = '';
    public string $method = 'POST';
    public ?string $id = null;
    public ?string $name = null;
    public bool $validate = true;
    /** @var array<string, mixed> */
    public array $database = [];
    public ?string $html = null;
    public string $uploads = '';
    public bool $csrf = true;
    public ?string $lastError = null;
    public bool $returnBool = false;
    public bool $autosave = false;
    public bool $ajaxSubmit = false;
    public bool $loadAssets = true;
    public string $cspNonce = '';
    public ?string $style = null;
    public ?string $enctype = null;
    /** @var callable|null */
    public $customValidator = null;
    /** @var callable|null */
    public $customHandler = null;
    /** @var array<int|string, mixed> */
    public array $results = [];
    public bool $enforceWhitelist = false;

    public function __construct(?mysqli $mysqli_connection = null)
    {
    }

    public function resolveFormId(): string
    {
        return '';
    }

    public function cleanupCsrfTokens(?string $specificFormId = null): void
    {
    }

    public function generateCsrfToken(): void
    {
    }

    public function getCsrfToken(): string
    {
        return '';
    }

    public function allowField(string $fieldName): void
    {
    }

    public function allowRawField(string $fieldName): void
    {
    }

    public function allowRichField(string $fieldName): void
    {
    }

    public function escape(?string $value): string
    {
        return (string) $value;
    }

    /**
     * @param mixed $default
     * @return mixed
     */
    public function getSecure(string $key, $default = null, string $type = 'string', string $method = 'both')
    {
        return $default;
    }

    public function validateCsrfToken(?string $token, ?string $formInstanceId = null): bool
    {
        return false;
    }

    public function setFieldBounds(string $fieldName, ?float $min = null, ?float $max = null): void
    {
    }

    /**
     * @param mixed $value
     */
    public function verifySignature(string $fieldName, $value, ?string $signature): bool
    {
        return false;
    }

    public function hasEffectiveWhere(): bool
    {
        return false;
    }

    /**
     * @param array<string, mixed> $post
     * @param array<string, mixed> $files
     * @param mixed $error
     */
    public function processSubmitted(array $post, array $files = [], &$error = null): bool|string
    {
        return false;
    }

    /**
     * @param array<string, mixed> $post
     * @param array<string, mixed> $files
     * @param mixed $error
     * @return array<string, mixed>|false
     */
    public function validateAndProcess(array $post, array $files = [], &$error = null): array|false
    {
        return false;
    }

    public function open(): void
    {
    }

    public function close(): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function text($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function pass($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function password($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function hidden($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function secureHidden($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function textarea($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function select($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function checkbox($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function radio($opt = []): void
    {
    }

    /**
     * @param string $string
     */
    public function clean($string): string
    {
        return (string) $string;
    }

    /** @param array<string, mixed> $opt */
    public function upload(array $opt = []): void
    {
    }

    /** @return array<string, mixed> */
    public function checkChunkStatus(string $fileGuid, int $totalChunks = 0): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $file
     * @return array<string, mixed>
     */
    public function processChunk(array $data, array $file): array
    {
        return [];
    }

    /** @param array<string, mixed> $opt */
    public function submit($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function image($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function resetbtn($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function button($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function iswitch($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function signature(array $opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function datet($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function timer($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function datetime($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function week($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function color($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function date5($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function time5($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function email($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function number($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function url($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function tel($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function search($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function range($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function month($opt = []): void
    {
    }

    /** @param array<string, mixed> $opt */
    public function money($opt = []): void
    {
    }

    /**
     * @param array<string, mixed> $staticData
     * @param array<string, mixed> $files
     * @return array<string, mixed>
     */
    public function processBatchUpload(array $staticData, string $fileInputName, string $tableName, array $files): array
    {
        return [];
    }

    public function mySQLOpen(): bool
    {
        return false;
    }

    public function mySQLRow(): void
    {
    }

    /** @param string $sql */
    public function mySQLQuery($sql): bool
    {
        return false;
    }

    /** @param string $error */
    public function saveerror($error): void
    {
    }
}
