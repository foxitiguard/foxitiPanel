<?php
declare(strict_types=1);

/**
 * FoxitiPortal test bootstrap.
 *
 * Provides a lightweight, dependency-free test runner so the project's
 * tests can be executed with plain `php` (no phpunit/composer required).
 *
 * Usage:
 *   php tests/run.php               # run every test under tests/
 *   php tests/run.php tests/Unit    # run one directory
 */

require __DIR__ . '/../vendor/autoload.php';

ob_start();

use FoxitiPortal\Core\Database;
use FoxitiPortal\Security\Auth;
use FoxitiPortal\Security\RateLimiter;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Services\AuthService;

$config = require __DIR__ . '/../config/database.php';

$passed = 0;
$failed = 0;
$skipped = 0;
$currentFile = '';

function pass(string $message): void
{
    global $passed;
    $passed++;
    echo "  ✓ $message" . PHP_EOL;
}

function fail(string $message): void
{
    global $failed;
    $failed++;
    echo "  ✗ $message" . PHP_EOL;
}

function skip(string $message): void
{
    global $skipped;
    $skipped++;
    echo "  - $message" . PHP_EOL;
}

function assertTrue(bool $condition, string $message): void
{
    if ($condition) {
        pass($message);
    } else {
        fail($message);
    }
}

function assertEquals(mixed $expected, mixed $actual, string $message): void
{
    if ($expected === $actual) {
        pass($message);
    } else {
        fail("$message (expected " . var_export($expected, true) . ", got " . var_export($actual, true) . ")");
    }
}

function assertNotEquals(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        pass($message);
    } else {
        fail("$message (both are " . var_export($actual, true) . ")");
    }
}

function assertStringContainsString(string $needle, string $haystack, string $message): void
{
    if (str_contains($haystack, $needle)) {
        pass($message);
    } else {
        fail("$message (expected to contain: $needle)");
    }
}

/**
 * Create a fresh organization + user in the database and return their ids.
 */
function createTestUser(string $email = null): array
{
    global $config;
    $db = new Database($config);
    $slug = 'test_org_' . bin2hex(random_bytes(4));
    $db->query("INSERT INTO organizations (name, slug) VALUES (?, ?)", ['Test Org ' . $slug, $slug]);
    $orgId = (int)$db->pdo()->lastInsertId();
    $email = $email ?? 'user_' . bin2hex(random_bytes(4)) . '@example.com';
    $passwordHash = \FoxitiPortal\Security\Auth::hashPassword('secret123');
    $db->query(
        "INSERT INTO users (organization_id, name, email, password_hash, status) VALUES (?, ?, ?, ?, 'active')",
        [$orgId, 'Test User', $email, $passwordHash]
    );
    $userId = (int)$db->pdo()->lastInsertId();
    return ['organization_id' => $orgId, 'user_id' => $userId, 'email' => $email];
}

/**
 * Destroy the current session completely so RateLimiter/Auth state is clean.
 */
function resetSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'] ?? false, $p['httponly'] ?? true);
    }
    session_destroy();
}

/**
 * Run a single test file by including it. The file must call the global
 * helper functions (pass/fail/skip/assert*) to register results.
 */
function runFile(string $file): void
{
    global $currentFile;
    $currentFile = $file;
    resetSession();
    require $file;
    echo "=== $file ===" . PHP_EOL;
}

