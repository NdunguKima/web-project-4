<?php
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function post($key, $default = null) { return $_POST[$key] ?? $default; }
function get($key, $default = null)  { return $_GET[$key]  ?? $default; }

function ensure_csrf(): void {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
}
function check_csrf(): void {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
        http_response_code(400);
        die("Bad CSRF token");
    }
}
