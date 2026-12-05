<?php
class Auth
{
    public static function user(): ?array
    {
        static $user = false;
        if ($user === false) {
            $user = isset($_SESSION['uid'])
                ? Database::one('SELECT id, name, username, role FROM users WHERE id = ?', [$_SESSION['uid']])
                : null;
        }
        return $user;
    }

    public static function attempt(string $username, string $password): bool
    {
        $u = Database::one('SELECT * FROM users WHERE username = ?', [$username]);
        if (!$u || !password_verify($password, $u['password'])) return false;
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        return true;
    }

    public static function isAdmin(): bool { return (self::user()['role'] ?? '') === 'admin'; }

    public static function requireLogin(): void { if (!self::user()) redirect('login'); }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            flash('Halaman tersebut khusus admin.', 'error');
            redirect('dashboard');
        }
    }
}
