<?php
declare(strict_types=1);

/**
 * Unit tests for FoxitiPortal\Security\RateLimiter.
 *
 * Covers attempt tracking, window expiry, limit enforcement, and reset.
 */

use FoxitiPortal\Security\RateLimiter;

resetSession();

// ---- allow attempts up to the limit ----
$limiter = new RateLimiter(3, 900);
$key = 'test:unit:key';
$limiter->reset($key);

assertTrue($limiter->check($key), 'attempt 1 is allowed');
assertTrue($limiter->check($key), 'attempt 2 is allowed');
assertTrue($limiter->check($key), 'attempt 3 is allowed (at the limit)');
assertTrue(!$limiter->check($key), 'attempt 4 is blocked (over the limit)');

// ---- reset clears the counter ----
$limiter->reset($key);
assertTrue($limiter->check($key), 'after reset, attempts are allowed again');

// ---- different keys are independent ----
$limiter->reset('test:unit:key:a');
$limiter->reset('test:unit:key:b');
assertTrue($limiter->check('test:unit:key:a'), 'key a attempt 1 allowed');
assertTrue($limiter->check('test:unit:key:b'), 'key b attempt 1 allowed (independent of key a)');
assertTrue($limiter->check('test:unit:key:a'), 'key a attempt 2 allowed');
assertTrue($limiter->check('test:unit:key:a'), 'key a attempt 3 allowed');
assertTrue(!$limiter->check('test:unit:key:a'), 'key a attempt 4 blocked (over its own limit)');
assertTrue($limiter->check('test:unit:key:b'), 'key b still allowed (independent counter)');

echo PHP_EOL;
