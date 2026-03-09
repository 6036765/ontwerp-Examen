<?php
/**
 * Authenticatie en autorisatie - AVG-proof sessie
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isIngelogd(): bool {
    return !empty($_SESSION['gebruiker_id']);
}

function getGebruiker(): ?array {
    if (!isIngelogd()) return null;
    return $_SESSION['gebruiker'] ?? null;
}

function getRol(): ?string {
    $u = getGebruiker();
    return $u['rol'] ?? null;
}

function isDirectie(): bool { return getRol() === ROL_DIRECTIE; }
function isMedewerker(): bool { return getRol() === ROL_MEDEWERKER; }
function isKlant(): bool { return getRol() === ROL_KLANT; }
function isPersoneel(): bool { return isDirectie() || isMedewerker(); }

function redirect(string $path): void {
    header('Location: ' . APP_URL . BASE_PATH . $path);
    exit;
}

function vereisInloggen(): void {
    if (!isIngelogd()) {
        redirect('/login.php');
    }
}

function vereisRol(string ...$rollen): void {
    vereisInloggen();
    if (!in_array(getRol(), $rollen, true)) {
        $_SESSION['flash_error'] = 'Geen toegang tot deze pagina.';
        redirect('/index.php');
    }
}

function login(array $gebruiker): void {
    $_SESSION['gebruiker_id'] = (int) $gebruiker['id'];
    $_SESSION['gebruiker'] = [
        'id' => (int) $gebruiker['id'],
        'email' => $gebruiker['email'],
        'rol' => $gebruiker['rol'],
        'klant_id' => $gebruiker['klant_id'] ? (int) $gebruiker['klant_id'] : null,
        'actief' => (bool) $gebruiker['actief'],
    ];
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function flash(string $key): ?string {
    $v = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
    return $v;
}
