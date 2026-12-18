<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    // Display login page
public function login(): void
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    require __DIR__ . '/../Views/auth/login.php';
}

    // Display signup page
    public function signup(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require __DIR__ . '/../Views/auth/signup.php';
    }

    // Process signup form
    public function signupSubmit(): void
    {
        // Verify CSRF token
        $submittedToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            empty($submittedToken) ||
            empty($sessionToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            http_response_code(419);
            echo 'Invalid or expired security token. Please reload the signup page.';
            return;
        }

        // Register user
        $authService = new AuthService();
        $result = $authService->register($_POST);

        if (!$result['success']) {
            $_SESSION['signup_error'] = $result['message'];

            header('Location: /daily-work-report/public/signup');
            exit;
        }

        $_SESSION['signup_success'] = $result['message'];

        // Generate a fresh token
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: /daily-work-report/public/login');
        exit;
    }

    // Process login form
    public function loginSubmit(): void
    {
        // Verify CSRF token
        $submittedToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            empty($submittedToken) ||
            empty($sessionToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            http_response_code(419);
            echo 'Invalid or expired security token. Please reload the login page.';
            return;
        }

        // Get login details
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Authenticate user
        $authService = new AuthService();
        $result = $authService->login($email, $password);

        if (!$result['success']) {
            $_SESSION['login_error'] = $result['message'];

            header('Location: /daily-work-report/public/login');
            exit;
        }

        // Start a fresh authenticated session
        session_regenerate_id(true);

        $_SESSION['user_id'] = $result['user']['id'];
        $_SESSION['role'] = $result['user']['role'];
        $_SESSION['display_name'] = $result['user']['display_name'];

        // Generate a fresh CSRF token
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: /daily-work-report/public/dashboard');
        exit;
    }

public function logout(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header('Location: /daily-work-report/public/login');
    exit;
}

}
