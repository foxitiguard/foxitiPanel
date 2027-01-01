<?php
declare(strict_types=1);

/**
 * Unit tests for FoxitiPortal\Security\Csrf.
 */

use FoxitiPortal\Security\Csrf;

resetSession();

// ---- token generation ----
$tokenA = Csrf::token();
$tokenB = Csrf::token();
assertTrue(is_string($tokenA) && $tokenA !== '', 'token() returns a non-empty string');
assertEquals(strlen($tokenA), 64, 'token() is 64 hex chars (32 random bytes)');
assertEquals($tokenA, $tokenB, 'token() returns the same token within a session');
assertTrue((bool) preg_match('/^[0-9a-f]{64}$/', $tokenA), 'token() is hexadecimal');

// ---- verify ----
assertTrue(Csrf::verify($tokenA), 'verify() accepts the current token');
assertTrue(!Csrf::verify('wrongtoken'), 'verify() rejects a wrong token');
assertTrue(!Csrf::verify(null), 'verify() rejects null');
assertTrue(!Csrf::verify(''), 'verify() rejects an empty string');

// ---- reset session produces a new token ----
resetSession();
$tokenC = Csrf::token();
assertNotEquals($tokenA, $tokenC, 'a new session produces a new token');

echo PHP_EOL;
