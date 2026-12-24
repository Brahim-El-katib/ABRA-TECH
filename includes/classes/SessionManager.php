<?php
/**
 * SessionManager
 *
 * Hardened wrapper around PHP's native session for anonymous guest cart,
 * flash messages, CSRF tokens, and lightweight sliding-window rate limiting.
 */
class SessionManager
{
    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            @ini_set('session.use_strict_mode', '1');
            @ini_set('session.use_only_cookies', '1');
            @ini_set('session.cookie_httponly', '1');

            $isHttps = (
                (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
            );

            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'domain'   => '',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        session_start();

        // Ensure a fresh CSRF token exists for the session
        if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
    }

    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Return the current session CSRF token.
     */
    public function csrfToken(): string
    {
        if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    /**
     * Timing-safe CSRF token verification.
     */
    public function verifyCsrf(?string $token): bool
    {
        $expected = $_SESSION['_csrf'] ?? '';
        if (!is_string($expected) || $expected === '' || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($expected, $token);
    }

    /**
     * Session sliding-window rate limiter to stop automated form spam.
     * Returns true when the request is allowed, false when limit is exceeded.
     */
    public function checkRateLimit(string $bucket, int $maxHits = 5, int $windowSeconds = 600): bool
    {
        $now = time();
        $hits = $_SESSION['_rl'][$bucket] ?? [];
        if (!is_array($hits)) {
            $hits = [];
        }
        $cutoff = $now - $windowSeconds;
        $hits = array_values(array_filter($hits, static fn($ts): bool => is_int($ts) && $ts > $cutoff));
        if (count($hits) >= $maxHits) {
            $_SESSION['_rl'][$bucket] = $hits;
            return false;
        }
        $hits[] = $now;
        $_SESSION['_rl'][$bucket] = $hits;
        return true;
    }

    /**
     * Set a flash message when $message is provided, otherwise read and
     * clear any previously stored flash message for $key.
     */
    public function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
}
