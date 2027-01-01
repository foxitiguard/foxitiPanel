<?php
declare(strict_types=1);

/**
 * Unit tests for FoxitiPortal\Security\Auth.
 *
 * Covers password hashing/verification and session-based auth state.
 */

use FoxitiPortal\Security\Auth;

resetSession();

// ---- password hashing ----
$hash = Auth::hashPassword('secret123');
assertTrue(is_string($hash) && $hash !== '', 'hashPassword returns a non-empty string');
assertTrue($hash !== 'secret123', 'hashPassword does not return the plain password');
assertTrue(str_starts_with($hash, '$argon2id$'), 'hashPassword uses argon2id');
assertTrue(Auth::verifyPassword('secret123', $hash), 'verifyPassword accepts the correct password');
assertTrue(!Auth::verifyPassword('wrongpassword', $hash), 'verifyPassword rejects the wrong password');

// different passwords produce different hashes
$hashA = Auth::hashPassword('secret123');
$hashB = Auth::hashPassword('secret123');
assertNotEquals($hashA, $hashB, 'hashPassword is randomized (argon2id salt)');

// ---- session auth ----
resetSession();
Auth::login(['id' => 42, 'organization_id' => 7]);
assertTrue(Auth::check(), 'check() is true after login');
assertEquals(42, Auth::userId(), 'userId() returns the logged-in user id');
assertEquals(7, Auth::organizationId(), 'organizationId() returns the organization id');

Auth::logout();
assertTrue(!Auth::check(), 'check() is false after logout');
assertEquals(null, Auth::userId(), 'userId() is null after logout');
assertEquals(null, Auth::organizationId(), 'organizationId() is null after logout');

// ---- login with missing session starts one ----
resetSession();
session_write_close();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
Auth::login(['id' => 9, 'organization_id' => 3]);
assertTrue(Auth::check(), 'login() starts a session when none exists');
resetSession();

echo PHP_EOL;
