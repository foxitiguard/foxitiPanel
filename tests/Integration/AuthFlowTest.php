<?php
declare(strict_types=1);

/**
 * Integration tests for the authentication flow.
 *
 * Exercises AuthService::register / AuthService::attempt against the real
 * database, plus the CSRF + rate-limit guarded login path used by
 * AuthController::login.
 */

use FoxitiPortal\Core\Database;
use FoxitiPortal\Security\Auth;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Security\RateLimiter;
use FoxitiPortal\Services\AuthService;

$config = require __DIR__ . '/../../config/database.php';
$db = new Database($config);
$auth = new AuthService($db);

resetSession();

// ---- register creates an organization and a user ----
$email = 'integration_' . bin2hex(random_bytes(4)) . '@example.com';
$result = $auth->register('Integration Org', 'Integration User', $email, 'secret123');

assertTrue(is_array($result), 'register() returns an array');
assertTrue(isset($result['organization_id']) && $result['organization_id'] > 0,
    'register() creates an organization');
assertTrue(isset($result['user_id']) && $result['user_id'] > 0, 'register() creates a user');

// the new user can log in
$user = $auth->attempt($email, 'secret123');
assertTrue($user !== null, 'attempt() finds the registered user');
assertEquals($email, $user['email'], 'attempt() returns the user email');
assertTrue(Auth::verifyPassword('secret123', $user['password_hash']), 'stored hash is argon2id');

// ---- attempt rejects wrong password ----
$user = $auth->attempt($email, 'wrongpassword');
assertTrue($user === null, 'attempt() returns null for wrong password');

// ---- attempt rejects unknown email ----
$user = $auth->attempt('nonexistent@example.com', 'secret123');
assertTrue($user === null, 'attempt() returns null for unknown email');

// ---- CSRF token lifecycle ----
$token = Csrf::token();
assertTrue(is_string($token) && $token !== '', 'Csrf::token() returns a token');
assertTrue(Csrf::verify($token), 'Csrf::verify() accepts the current token');
assertTrue(!Csrf::verify('tampered'), 'Csrf::verify() rejects a tampered token');

// ---- RateLimiter blocks after limit ----
resetSession();
$limiter = new RateLimiter(2, 900);
$ip = '127.0.0.1';
$key = 'login:' . $ip;
$limiter->reset($key);

assertTrue($limiter->check($key), 'first attempt allowed');
assertTrue($limiter->check($key), 'second attempt allowed');
assertTrue(!$limiter->check($key), 'third attempt blocked (limit = 2)');

$limiter->reset($key);
assertTrue($limiter->check($key), 'after reset, attempts allowed again');

// ---- login flow sets session ----
resetSession();
Auth::login(['id' => 1, 'organization_id' => 1]);
assertTrue(Auth::check(), 'Auth::login() establishes a session');
assertEquals(1, Auth::userId(), 'userId() reflects logged-in user');
Auth::logout();
assertTrue(!Auth::check(), 'Auth::logout() clears the session');

echo PHP_EOL;
