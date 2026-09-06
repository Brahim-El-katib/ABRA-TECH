<?php
/**
 * SessionManager
 *
 * Thin wrapper around PHP's native session so the rest of the app never
 * touches $_SESSION directly. Used for the cart and one-shot flash
 * messages (e.g. "message sent", "item added to cart").
 *
 * There is no account/login concept stored here — only anonymous,
 * per-browser session data (cart contents and flash messages).
 */
class SessionManager
{
    public function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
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
