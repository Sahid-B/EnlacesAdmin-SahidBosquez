<?php
namespace Framework;

class SessionManager
{
    public static function ensureStarted()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function flash($key, $value)
    {
        self::ensureStarted();
        if (!isset($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash($key, $default = null)
    {
        self::ensureStarted();
        if (isset($_SESSION['_flash'][$key])) {
            $val = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $val;
        }
        return $default;
    }

    public static function put($key, $value)
    {
        self::ensureStarted();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        self::ensureStarted();
        return $_SESSION[$key] ?? $default;
    }
}
