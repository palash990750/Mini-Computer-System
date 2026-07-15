<?php

class Auth
{
    /**
     * Get logged-in user
     */
    public static function user(): ?array
    {
        if (empty($_SESSION['user']['id'])) {
            return null;
        }

        static $user = null;

        if ($user !== null) {
            return $user;
        }

        $stmt = Database::pdo()->prepare("
            SELECT *
            FROM admins
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([
            (int)$_SESSION['user']['id']
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            unset($_SESSION['user']);
            return null;
        }

        return $user;
    }

    /**
     * Check login
     */
    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * Require login
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please login first.');
            redirect('login');
            exit;
        }
    }

    /**
     * Require admin
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();

        $user = self::user();

        if (!$user) {
            flash('error', 'Access denied.');
            redirect('login');
            exit;
        }

        // Remove this block if your admins table doesn't have a role column.
        if (isset($user['role']) && strtolower($user['role']) !== 'admin') {
            flash('error', 'Only administrators can access this page.');
            redirect('dashboard');
            exit;
        }
    }

    /**
     * Login user
     */
    public static function login(array $admin): void
    {
        $_SESSION['user'] = [
            'id' => (int)$admin['id']
        ];
    }

    /**
     * Logout
     */
    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
    }
}