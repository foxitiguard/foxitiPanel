<?php
declare(strict_types=1);

use FoxitiPortal\Core\Database;
use FoxitiPortal\Security\Auth;
use FoxitiPortal\Security\Rbac;

$config = require __DIR__ . '/../../config/database.php';
$db = new Database($config);

$orgId = 1;
$userId = 1;

// Ensure a user/org exist for permission checks (AuthFlowTest creates these; assume seeded).
resetSession();
Auth::login(['id' => $userId, 'organization_id' => $orgId]);

// ---- Rbac instance method works (not static) ----
$rbac = new Rbac($db->pdo());
assertTrue($rbac instanceof Rbac, 'Rbac instantiates with PDO');

// ---- MembershipCategory CRUD ----
$catModel = new \FoxitiPortal\Models\MembershipCategory($db);
$catId = $catModel->create($orgId, [
    'name' => 'Test Category ' . bin2hex(random_bytes(3)),
    'slug' => 'test-cat-' . bin2hex(random_bytes(3)),
    'description' => 'integration test category',
    'benefits' => ['Benefit A', 'Benefit B'],
    'price' => 100.00,
    'validity_months' => 6,
    'color_code' => '#dc2626',
    'is_active' => 1,
]);
assertTrue(is_int($catId) && $catId > 0, 'MembershipCategory::create returns id');

$cat = $catModel->find($orgId, (int)$catId);
assertTrue(is_array($cat) && $cat['name'] !== '', 'MembershipCategory::find returns row');

$cats = $catModel->getAll($orgId);
assertTrue(is_array($cats) && count($cats) >= 1, 'MembershipCategory::getAll returns rows');

// ---- MembershipMember CRUD ----
$memberModel = new \FoxitiPortal\Models\MembershipMember($db);
$memberCode = 'MEM-' . bin2hex(random_bytes(4));
$memberId = $memberModel->create($orgId, [
    'member_id' => $memberCode,
    'category_id' => $catId,
    'first_name' => 'Test',
    'last_name' => 'Member',
    'email' => 'testmember@example.com',
    'phone' => '01700000000',
    'gender' => 'male',
    'date_of_birth' => '1990-01-01',
    'address' => 'Dhaka',
    'city' => 'Dhaka',
    'postal_code' => '1200',
    'country' => 'Bangladesh',
    'photo_path' => null,
    'status' => 'active',
    'joined_at' => date('Y-m-d'),
    'expires_at' => date('Y-m-d', strtotime('+6 months')),
]);
assertTrue(is_int($memberId) && $memberId > 0, 'MembershipMember::create returns id');

$member = $memberModel->find($orgId, (int)$memberId);
assertTrue(is_array($member) && $member['member_id'] === $memberCode, 'MembershipMember::find returns row');

$found = $memberModel->findByMemberId($orgId, $memberCode);
assertTrue(is_array($found), 'MembershipMember::findByMemberId works');

$dup = $memberModel->findByMemberId($orgId, 'NONEXISTENT-CODE-XYZ');
assertTrue($dup === null || $dup === false, 'findByMemberId returns null for missing code');

// ---- MembershipCardToken ----
$cardModel = new \FoxitiPortal\Models\MembershipCard($db);
$cardId = $cardModel->create($orgId, [
    'member_id' => $memberId,
    'card_number' => 'CARD-' . bin2hex(random_bytes(4)),
    'status' => 'active',
]);
assertTrue(is_int($cardId) && $cardId > 0, 'MembershipCard::create returns id');

$tokenModel = new \FoxitiPortal\Models\MembershipCardToken($db);
$rawToken = bin2hex(random_bytes(16));
$tokenId = $tokenModel->create($orgId, $cardId, $rawToken, 'https://example.com/verify/' . $rawToken, date('Y-m-d', strtotime('+6 months')));
assertTrue(is_int($tokenId) && $tokenId > 0, 'MembershipCardToken::create returns id');

$tok = $tokenModel->findByToken($rawToken);
assertTrue(is_array($tok), 'MembershipCardToken::findByToken finds row');

$tokMissing = $tokenModel->findByToken('does-not-exist-token');
assertTrue($tokMissing === null || $tokMissing === false, 'findByToken returns null for missing token');

// ---- MembershipNfcDevice ----
$nfcModel = new \FoxitiPortal\Models\MembershipNfcDevice($db);
$nfcUid = 'NFC-' . bin2hex(random_bytes(4));
$nfcId = $nfcModel->register($orgId, (int)$memberId, $nfcUid, 'Test Device');
assertTrue(is_int($nfcId) && $nfcId > 0, 'MembershipNfcDevice::register returns id');

$dev = $nfcModel->findByUid($nfcUid);
assertTrue(is_array($dev), 'MembershipNfcDevice::findByUid finds row');

// ---- MembershipPartner / Offer / Redemption ----
$partnerModel = new \FoxitiPortal\Models\MembershipPartner($db);
$partnerId = $partnerModel->create($orgId, [
    'name' => 'Test Partner ' . bin2hex(random_bytes(3)),
    'slug' => 'test-partner-' . bin2hex(random_bytes(3)),
    'website' => 'https://example.com',
    'contact_email' => 'partner@example.com',
    'contact_phone' => '01700000001',
    'address' => 'Dhaka',
    'is_active' => 1,
]);
assertTrue(is_int($partnerId) && $partnerId > 0, 'MembershipPartner::create returns id');

$offerModel = new \FoxitiPortal\Models\MembershipOffer($db);
$offerId = $offerModel->create($orgId, [
    'partner_id' => $partnerId,
    'title' => 'Test Offer',
    'description' => 'Test offer desc',
    'discount_type' => 'percent',
    'discount_value' => 10.0,
    'min_spend' => 100.0,
    'max_discount' => 50.0,
    'valid_from' => date('Y-m-d'),
    'valid_to' => date('Y-m-d', strtotime('+6 months')),
    'terms' => 'terms',
    'is_active' => 1,
]);
assertTrue(is_int($offerId) && $offerId > 0, 'MembershipOffer::create returns id');

$redemptionModel = new \FoxitiPortal\Models\MembershipRedemption($db);
$redId = $redemptionModel->record($orgId, (int)$memberId, (int)$offerId, 'test redemption', '127.0.0.1');
assertTrue(is_int($redId) && $redId > 0, 'MembershipRedemption::record returns id');

// ---- MembershipImportJob ----
$importModel = new \FoxitiPortal\Models\MembershipImportJob($db);
$jobId = $importModel->create($orgId, 'test.csv', 3);
assertTrue(is_int($jobId) && $jobId > 0, 'MembershipImportJob::create returns id');
$importModel->addError($jobId, 2, 'MEM-X', ['First name required']);
$importModel->updateProgress($jobId, 2, 1, 'completed');

// ---- MembershipVerificationLog ----
$verifyModel = new \FoxitiPortal\Models\MembershipVerificationLog($db);
$logId = $verifyModel->log($orgId, null, null, (int)$memberId, 'active', 'public_qr', '127.0.0.1', 'PHPUnit');
assertTrue(is_int($logId) && $logId > 0, 'MembershipVerificationLog::log returns id');

$recent = $verifyModel->getRecent($orgId, 5);
assertTrue(is_array($recent), 'MembershipVerificationLog::getRecent returns array');

// ---- Stats ----
$stats = $memberModel->stats($orgId);
assertTrue(is_array($stats), 'MembershipMember::stats returns array');

echo PHP_EOL;
Auth::logout();
