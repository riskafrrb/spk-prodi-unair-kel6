<?php
class AuthController
{
    public function login(): void
    {
        if (Auth::user()) redirect('dashboard');
        $error = '';
        if (is_post()) {
            csrf_check();
            if (Auth::attempt(input('username'), (string) ($_POST['password'] ?? ''))) redirect('dashboard');
            sleep(1);
            $error = 'Username atau password salah.';
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        if (is_post()) { csrf_check(); $_SESSION = []; session_destroy(); }
        redirect('login');
    }
}
