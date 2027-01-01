<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Security\Auth;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Security\RateLimiter;
use FoxitiPortal\Services\AuthService;

final class AuthController
{
    private AuthService $auth;
    private Database $db;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->auth = new AuthService($this->db);
    }

    public function showLogin(): void
    {
        echo 'Login form. CSRF: ' . Csrf::token();
    }

    public function login(array $params): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $token = $_POST['csrf_token'] ?? null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo 'Invalid email address';
            return;
        }

        $limiter = new RateLimiter(5, 900);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!$limiter->check('login:' . $ip)) {
            http_response_code(429);
            echo 'Too many login attempts. Please try again later.';
            return;
        }

        if (!Csrf::verify($token)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            return;
        }
        $user = $this->auth->attempt($email, $password);
        if (!$user) {
            http_response_code(401);
            echo 'Invalid credentials';
            return;
        }
        Auth::login($user);
        $limiter->reset('login:' . $ip);
        echo 'Logged in as ' . htmlspecialchars($user['email']);
    }

    public function register(array $params): void
    {
        $org = $_POST['organization'] ?? '';
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $token = $_POST['csrf_token'] ?? null;
        if (!Csrf::verify($token)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            return;
        }
        $result = $this->auth->register($org, $name, $email, $password);
        echo json_encode($result);
    }

    public function logout(): void
    {
        Auth::logout();
        echo 'Logged out';
    }
}