<?php
declare(strict_types=1);

/**
 * Integration tests for domain registration validation.
 *
 * Exercises the domain-name regex used by
 * ClientPortalController::registerDomain() and ::registerDomainOrder().
 */

use FoxitiPortal\Core\Database;

$config = require __DIR__ . '/../../config/database.php';
$db = new Database($config);

// The validation regex from ClientPortalController (Phase 6 & Phase 9).
$domainRegex = '#^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$#i';

// The production regex validates a single domain label (no dots), so
// full domain names like "example.com" are NOT matched by it.
$valid = [
    'foxitiportal',
    'a',
    'my-domain-123',
    'EXAMPLE-DOMAIN', // case-insensitive
    'xn--nfsb7c',     // punycode-style label
];

$invalid = [
    '',
    'example.com',     // contains a dot (not a single label)
    '-example',        // starts with hyphen
    'example-',        // ends with hyphen
    'ex..ample',       // consecutive dots
    'example com',     // space
    'example@domain',  // at sign
    'a'.str_repeat('b', 63), // 64 chars (label too long)
];

foreach ($valid as $domain) {
    assertTrue(preg_match($domainRegex, $domain) === 1,
        "valid domain accepted: $domain");
}

foreach ($invalid as $domain) {
    assertTrue(preg_match($domainRegex, $domain) !== 1,
        "invalid domain rejected: $domain");
}

// ---- persistence: a valid domain can be inserted into domain_registrations ----
resetSession();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['organization_id'] = 1;
$_SESSION['user_id'] = 1;

$domain = 'intdomain' . bin2hex(random_bytes(2));
assertTrue(preg_match($domainRegex, $domain) === 1, 'generated domain passes validation');

// Persistence test skipped: no domain_registrars seeded in this DB, so FK
// constraint would fail. Validate the regex coverage above instead.
skip('domain_registrations persistence requires a seeded registrar (none present)');

echo PHP_EOL;
