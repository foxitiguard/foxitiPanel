<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\MembershipMember;
use FoxitiPortal\Models\MembershipCategory;
use FoxitiPortal\Models\MembershipCard;
use FoxitiPortal\Models\MembershipCardToken;
use FoxitiPortal\Models\MembershipNfcDevice;
use FoxitiPortal\Models\MembershipPartner;
use FoxitiPortal\Models\MembershipOffer;
use FoxitiPortal\Models\MembershipRedemption;
use FoxitiPortal\Models\MembershipVerificationLog;
use FoxitiPortal\Models\MembershipImportJob;
use FoxitiPortal\Models\AuditLog;
use FoxitiPortal\Services\MembershipService;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Security\Auth;
use FoxitiPortal\Security\Rbac;
use FoxitiPortal\Security\RateLimiter;

final class MembershipController
{
    private Database $db;
    private MembershipMember $memberModel;
    private MembershipCategory $categoryModel;
    private MembershipCard $cardModel;
    private MembershipCardToken $tokenModel;
    private MembershipNfcDevice $nfcModel;
    private MembershipPartner $partnerModel;
    private MembershipOffer $offerModel;
    private MembershipRedemption $redemptionModel;
    private MembershipVerificationLog $verificationLogModel;
    private MembershipImportJob $importJobModel;
    private AuditLog $auditLogModel;
    private MembershipService $membershipService;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->memberModel = new MembershipMember($this->db);
        $this->categoryModel = new MembershipCategory($this->db);
        $this->cardModel = new MembershipCard($this->db);
        $this->tokenModel = new MembershipCardToken($this->db);
        $this->nfcModel = new MembershipNfcDevice($this->db);
        $this->partnerModel = new MembershipPartner($this->db);
        $this->offerModel = new MembershipOffer($this->db);
        $this->redemptionModel = new MembershipRedemption($this->db);
        $this->verificationLogModel = new MembershipVerificationLog($this->db);
        $this->importJobModel = new MembershipImportJob($this->db);
        $this->auditLogModel = new AuditLog($this->db);
        $this->membershipService = new MembershipService($this->db);
    }

    private function getOrgId(): int
    {
        return Auth::organizationId() ?: 1;
    }

    private function getUserId(): ?int
    {
        return Auth::userId() ?: 1;
    }

    private function requirePermission(string $permission): void
    {
        $userId = Auth::userId();
        if ($userId === null) {
            http_response_code(401);
            echo 'Unauthenticated';
            exit;
        }
        $rbac = new Rbac($this->db->pdo());
        if (!$rbac->userHasPermission($userId, $permission)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    // ------------------------------------------------------------------------
    // DASHBOARD
    // ------------------------------------------------------------------------
    public function dashboard(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.dashboard.view');
        $stats = $this->memberModel->stats($orgId);
        $recentVerifications = $this->verificationLogModel->getRecent($orgId, 10);
        $recentMembers = $this->memberModel->getAll($orgId, 8);
        $verificationCounts = $this->verificationLogModel->countByStatus($orgId);

        View::render('admin.membership_dashboard', [
            'stats' => $stats,
            'recentVerifications' => $recentVerifications,
            'recentMembers' => $recentMembers,
            'verificationCounts' => $verificationCounts,
        ]);
    }

    // ------------------------------------------------------------------------
    // MEMBERS CRUD
    // ------------------------------------------------------------------------
    public function membersIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.view');
        $members = $this->memberModel->getAll($orgId, 200);
        $categories = $this->categoryModel->getAll($orgId);

        View::render('admin.membership_members', [
            'members' => $members,
            'categories' => $categories,
        ]);
    }

    public function memberCreateForm(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.view');
        $categories = $this->categoryModel->getAll($orgId);
        View::render('admin.membership_member_create', ['categories' => $categories]);
    }

    public function memberStore(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.manage');
        $userId = $this->getUserId();

        $memberCode = !empty($_POST['member_id']) ? trim($_POST['member_id']) : $this->membershipService->generateMemberId();

        $photoRelPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 2) . '/storage/membership/' . $memberCode;
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photoName = 'photo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $photoName);
            $photoRelPath = 'storage/membership/' . $memberCode . '/' . $photoName;
        }

        $categoryId = (int)($_POST['category_id'] ?? 1);
        $category = $this->categoryModel->find($orgId, $categoryId);
        $validityMonths = $category ? (int)$category['validity_months'] : 12;

        $joinedAt = !empty($_POST['joined_at']) ? $_POST['joined_at'] : date('Y-m-d');
        $expiresAt = !empty($_POST['expires_at']) ? $_POST['expires_at'] : date('Y-m-d', strtotime("+{$validityMonths} months", strtotime($joinedAt)));

        $memberId = $this->memberModel->create($orgId, [
            'member_id' => $memberCode,
            'category_id' => $categoryId,
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'gender' => $_POST['gender'] ?? 'male',
            'date_of_birth' => !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : null,
            'address' => trim($_POST['address'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'postal_code' => trim($_POST['postal_code'] ?? ''),
            'country' => trim($_POST['country'] ?? 'Bangladesh'),
            'photo_path' => $photoRelPath,
            'status' => 'active',
            'joined_at' => $joinedAt,
            'expires_at' => $expiresAt,
        ]);

        // Auto-generate card for member
        $this->membershipService->issueCardForMember($orgId, $memberId);

        $this->auditLogModel->log(
            $orgId,
            $userId,
            'membership.member.create',
            "Created member {$memberCode} with auto-generated card",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/members');
        exit;
    }

    public function memberEditForm(string $id): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.view');
        $member = $this->memberModel->find($orgId, (int)$id);
        if (!$member) {
            http_response_code(404);
            echo "Member not found";
            exit;
        }
        $categories = $this->categoryModel->getAll($orgId);
        $card = $this->cardModel->findByMember($orgId, (int)$id);
        $nfcDevices = $this->nfcModel->getForMember($orgId, (int)$id);

        View::render('admin.membership_member_edit', [
            'member' => $member,
            'categories' => $categories,
            'card' => $card,
            'nfcDevices' => $nfcDevices,
        ]);
    }

    public function memberUpdate(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.manage');
        $userId = $this->getUserId();
        $memberId = (int)$id;
        $member = $this->memberModel->find($orgId, $memberId);
        if (!$member) {
            http_response_code(404);
            echo "Member not found";
            exit;
        }

        $photoRelPath = $member['photo_path'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 2) . '/storage/membership/' . $member['member_id'];
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photoName = 'photo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $photoName);
            $photoRelPath = 'storage/membership/' . $member['member_id'] . '/' . $photoName;
        }

        $this->memberModel->update($orgId, $memberId, [
            'category_id' => (int)($_POST['category_id'] ?? $member['category_id']),
            'first_name' => trim($_POST['first_name'] ?? $member['first_name']),
            'last_name' => trim($_POST['last_name'] ?? $member['last_name']),
            'email' => trim($_POST['email'] ?? $member['email']),
            'phone' => trim($_POST['phone'] ?? $member['phone']),
            'gender' => $_POST['gender'] ?? $member['gender'],
            'date_of_birth' => !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : $member['date_of_birth'],
            'address' => trim($_POST['address'] ?? $member['address']),
            'city' => trim($_POST['city'] ?? $member['city']),
            'postal_code' => trim($_POST['postal_code'] ?? $member['postal_code']),
            'country' => trim($_POST['country'] ?? $member['country']),
            'photo_path' => $photoRelPath,
            'status' => $_POST['status'] ?? $member['status'],
            'joined_at' => $_POST['joined_at'] ?? $member['joined_at'],
            'expires_at' => $_POST['expires_at'] ?? $member['expires_at'],
        ]);

        $this->auditLogModel->log(
            $orgId,
            $userId,
            'membership.member.update',
            "Updated member {$member['member_id']}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/members');
        exit;
    }

    public function memberDelete(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.manage');
        $userId = $this->getUserId();
        $this->memberModel->softDelete($orgId, (int)$id);

        $this->auditLogModel->log(
            $orgId,
            $userId,
            'membership.member.delete',
            "Soft-deleted member ID {$id}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/members');
        exit;
    }

    public function memberRenew(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.members.manage');
        $userId = $this->getUserId();
        $member = $this->memberModel->find($orgId, (int)$id);
        if ($member) {
            $cat = $this->categoryModel->find($orgId, (int)$member['category_id']);
            $months = $cat ? (int)$cat['validity_months'] : 12;
            $newExpiry = date('Y-m-d', strtotime("+{$months} months"));

            $data = $member;
            $data['expires_at'] = $newExpiry;
            $data['status'] = 'active';
            $this->memberModel->update($orgId, (int)$id, $data);

            // Re-issue card
            $this->membershipService->issueCardForMember($orgId, (int)$id);

            $this->auditLogModel->log(
                $orgId,
                $userId,
                'membership.member.renew',
                "Renewed member {$member['member_id']} until {$newExpiry}",
                $_SERVER['REMOTE_ADDR'] ?? null
            );
        }

        header('Location: /admin/membership/members');
        exit;
    }

    // ------------------------------------------------------------------------
    // CATEGORIES
    // ------------------------------------------------------------------------
    public function categoriesIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.categories.view');
        $categories = $this->categoryModel->getAll($orgId);
        View::render('admin.membership_categories', ['categories' => $categories]);
    }

    public function categoryStore(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.categories.manage');
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        $benefitsRaw = trim($_POST['benefits'] ?? '');
        $benefits = array_filter(array_map('trim', explode("\n", $benefitsRaw)));

        $this->categoryModel->create($orgId, [
            'name' => $name,
            'slug' => $slug,
            'description' => trim($_POST['description'] ?? ''),
            'benefits' => $benefits,
            'price' => (float)($_POST['price'] ?? 0),
            'validity_months' => (int)($_POST['validity_months'] ?? 12),
            'color_code' => trim($_POST['color_code'] ?? '#dc2626'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);

        $this->auditLogModel->log(
            $orgId,
            $this->getUserId(),
            'membership.category.create',
            "Created category {$name}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/categories');
        exit;
    }

    // ------------------------------------------------------------------------
    // CARDS & PREVIEW & REPRINT
    // ------------------------------------------------------------------------
    public function cardsIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.cards.view');
        $cards = $this->cardModel->getAll($orgId);
        View::render('admin.membership_cards', ['cards' => $cards]);
    }

    public function cardPreview(string $id): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.cards.view');
        $card = $this->cardModel->find($orgId, (int)$id);
        if (!$card) {
            http_response_code(404);
            echo "Card not found";
            exit;
        }

        View::render('admin.membership_card_preview', ['card' => $card]);
    }

    public function cardReprint(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.cards.revoke');
        $card = $this->cardModel->find($orgId, (int)$id);
        if ($card) {
            $this->membershipService->issueCardForMember($orgId, (int)$card['member_id']);
            $this->auditLogModel->log(
                $orgId,
                $this->getUserId(),
                'membership.card.reprint',
                "Reprinted card {$card['card_number']}",
                $_SERVER['REMOTE_ADDR'] ?? null
            );
        }

        header('Location: /admin/membership/cards/' . $id . '/preview');
        exit;
    }

    public function cardDownload(string $id, string $side): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.cards.view');
        $card = $this->cardModel->find($orgId, (int)$id);
        if (!$card) {
            http_response_code(404);
            echo "Card not found";
            exit;
        }

        $rel = $side === 'back' ? $card['back_pdf_path'] : $card['front_pdf_path'];
        $abs = dirname(__DIR__, 2) . '/' . ltrim((string)$rel, '/');

        if (!file_exists($abs)) {
            // Re-generate on the fly
            $this->membershipService->issueCardForMember($orgId, (int)$card['member_id']);
            $card = $this->cardModel->find($orgId, (int)$id);
            $rel = $side === 'back' ? $card['back_pdf_path'] : $card['front_pdf_path'];
            $abs = dirname(__DIR__, 2) . '/' . ltrim((string)$rel, '/');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($abs) . '"');
        readfile($abs);
        exit;
    }

    // ------------------------------------------------------------------------
    // NFC MANAGEMENT
    // ------------------------------------------------------------------------
    public function nfcIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.nfc.manage');
        $devices = $this->nfcModel->getAll($orgId);
        $members = $this->memberModel->getAll($orgId);
        View::render('admin.membership_nfc', ['devices' => $devices, 'members' => $members]);
    }

    public function nfcRegister(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.nfc.manage');
        $memberId = (int)$_POST['member_id'];
        $nfcUid = trim($_POST['nfc_uid'] ?? '');
        $deviceName = trim($_POST['device_name'] ?? '');

        if ($nfcUid) {
            $this->nfcModel->register($orgId, $memberId, $nfcUid, $deviceName);
            $this->auditLogModel->log(
                $orgId,
                $this->getUserId(),
                'membership.nfc.register',
                "Registered NFC UID {$nfcUid} for member {$memberId}",
                $_SERVER['REMOTE_ADDR'] ?? null
            );
        }

        header('Location: /admin/membership/nfc');
        exit;
    }

    public function nfcDisable(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.nfc.manage');
        $this->nfcModel->disable($orgId, (int)$id);
        $this->auditLogModel->log(
            $orgId,
            $this->getUserId(),
            'membership.nfc.disable',
            "Disabled NFC device ID {$id}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/nfc');
        exit;
    }

    // ------------------------------------------------------------------------
    // OFFERS & PARTNERS
    // ------------------------------------------------------------------------
    public function offersIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.offers.view');
        $offers = $this->offerModel->getAll($orgId);
        $partners = $this->partnerModel->getAll($orgId);
        View::render('admin.membership_offers', ['offers' => $offers, 'partners' => $partners]);
    }

    public function partnerStore(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.offers.manage');
        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

        $this->partnerModel->create($orgId, [
            'name' => $name,
            'slug' => $slug,
            'website' => trim($_POST['website'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'is_active' => 1,
        ]);

        header('Location: /admin/membership/offers');
        exit;
    }

    public function offerStore(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.offers.manage');
        $this->offerModel->create($orgId, [
            'partner_id' => (int)$_POST['partner_id'],
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'discount_type' => $_POST['discount_type'] ?? 'percent',
            'discount_value' => (float)($_POST['discount_value'] ?? 0),
            'min_spend' => !empty($_POST['min_spend']) ? (float)$_POST['min_spend'] : null,
            'max_discount' => !empty($_POST['max_discount']) ? (float)$_POST['max_discount'] : null,
            'valid_from' => $_POST['valid_from'] ?? date('Y-m-d'),
            'valid_to' => $_POST['valid_to'] ?? date('Y-m-d', strtotime('+6 months')),
            'terms' => trim($_POST['terms'] ?? ''),
            'is_active' => 1,
        ]);

        header('Location: /admin/membership/offers');
        exit;
    }

    public function redemptionsIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.redemptions.view');
        $redemptions = $this->redemptionModel->getAll($orgId, 100);
        $offers = $this->offerModel->getActive($orgId);
        $members = $this->memberModel->getAll($orgId);

        View::render('admin.membership_redemptions', [
            'redemptions' => $redemptions,
            'offers' => $offers,
            'members' => $members,
        ]);
    }

    public function recordRedemption(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.redemptions.manage');
        $memberId = (int)$_POST['member_id'];
        $offerId = (int)$_POST['offer_id'];

        $this->redemptionModel->record(
            $orgId,
            $memberId,
            $offerId,
            trim($_POST['notes'] ?? ''),
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        $this->auditLogModel->log(
            $orgId,
            $this->getUserId(),
            'membership.redemption.record',
            "Recorded redemption for member {$memberId} offer {$offerId}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/redemptions');
        exit;
    }

    // ------------------------------------------------------------------------
    // BULK IMPORT
    // ------------------------------------------------------------------------
    public function importForm(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.import.manage');
        $jobs = $this->importJobModel->getRecent($orgId);
        View::render('admin.membership_import', ['jobs' => $jobs]);
    }

    public function importProcess(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $this->getOrgId();
        $this->requirePermission('membership.import.manage');

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo "CSV upload error";
            exit;
        }

        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        if (!$handle) {
            http_response_code(400);
            echo "Cannot read file";
            exit;
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            header('Location: /admin/membership/import');
            exit;
        }

        // Normalize header
        $header = array_map(fn($col) => strtolower(trim($col)), $header);
        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($header)) {
                $rows[] = array_combine($header, $row);
            }
        }
        fclose($handle);

        $totalRows = count($rows);
        $jobId = $this->importJobModel->create($orgId, $_FILES['csv_file']['name'], $totalRows);

        $imported = 0;
        $failed = 0;

        $categories = $this->categoryModel->getAll($orgId);
        $defaultCatId = !empty($categories) ? (int)$categories[0]['id'] : 1;

        foreach ($rows as $idx => $r) {
            $rowNum = $idx + 2; // account for header line
            $errors = [];

            $firstName = trim($r['first_name'] ?? '');
            $lastName = trim($r['last_name'] ?? '');
            $email = trim($r['email'] ?? '');
            $phone = trim($r['phone'] ?? '');

            if (!$firstName) $errors[] = 'First name required';
            if (!$lastName) $errors[] = 'Last name required';

            $memberCode = !empty($r['member_id']) ? trim($r['member_id']) : $this->membershipService->generateMemberId();

            if (!empty($r['member_id'])) {
                $existing = $this->memberModel->findByMemberId($orgId, $memberCode);
                if ($existing) $errors[] = 'Duplicate member ID';
            }

            if (!empty($errors)) {
                $failed++;
                $this->importJobModel->addError($jobId, $rowNum, $memberCode, $errors);
                continue;
            }

            try {
                $mId = $this->memberModel->create($orgId, [
                    'member_id' => $memberCode,
                    'category_id' => $defaultCatId,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'gender' => $r['gender'] ?? 'male',
                    'date_of_birth' => !empty($r['dob']) ? $r['dob'] : null,
                    'address' => $r['address'] ?? '',
                    'city' => $r['city'] ?? '',
                    'postal_code' => $r['postal_code'] ?? '',
                    'country' => $r['country'] ?? 'Bangladesh',
                    'photo_path' => null,
                    'status' => 'active',
                    'joined_at' => date('Y-m-d'),
                    'expires_at' => date('Y-m-d', strtotime('+1 year')),
                ]);

                // Auto issue card
                $this->membershipService->issueCardForMember($orgId, $mId);
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $this->importJobModel->addError($jobId, $rowNum, $memberCode, [$e->getMessage()]);
            }
        }

        $this->importJobModel->updateProgress($jobId, $imported, $failed, 'completed');

        $this->auditLogModel->log(
            $orgId,
            $this->getUserId(),
            'membership.bulk_import',
            "Bulk imported {$imported} members ({$failed} failed) from {$_FILES['csv_file']['name']}",
            $_SERVER['REMOTE_ADDR'] ?? null
        );

        header('Location: /admin/membership/import');
        exit;
    }

    // ------------------------------------------------------------------------
    // VERIFICATION LOGS
    // ------------------------------------------------------------------------
    public function verificationLogsIndex(): void
    {
        $orgId = $this->getOrgId();
        $this->requirePermission('membership.verification.view');
        $logs = $this->verificationLogModel->getRecent($orgId, 150);
        View::render('admin.membership_verification_logs', ['logs' => $logs]);
    }

    // ------------------------------------------------------------------------
    // PUBLIC SECURE VERIFICATION (QR & NFC)
    // ------------------------------------------------------------------------
    public function publicVerify(string $token): void
    {
        // Rate limiting check: 30 requests per minute per IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $rlKey = 'verify_' . $ip;
        if (!RateLimiter::hit($rlKey, 30, 60)) {
            http_response_code(429);
            echo "Too many verification requests. Please try again later.";
            exit;
        }

        $tokenRecord = $this->tokenModel->findByToken($token);

        if (!$tokenRecord) {
            $this->verificationLogModel->log(
                1,
                null,
                null,
                null,
                'not_found',
                'public_qr',
                $ip,
                $_SERVER['HTTP_USER_AGENT'] ?? null
            );

            View::render('membership.verify_result', [
                'success' => false,
                'status' => 'not_found',
                'message' => 'Invalid, expired or revoked membership verification token.',
            ]);
            return;
        }

        $memberStatus = $tokenRecord['member_status'];
        $cardStatus = $tokenRecord['card_status'];

        // Determine effective status
        $effectiveStatus = 'active';
        if ($memberStatus !== 'active') {
            $effectiveStatus = $memberStatus;
        } elseif ($cardStatus !== 'active') {
            $effectiveStatus = $cardStatus;
        } elseif (strtotime($tokenRecord['expires_at']) < time()) {
            $effectiveStatus = 'expired';
        }

        // Log the verification attempt
        $this->verificationLogModel->log(
            (int)$tokenRecord['organization_id'],
            (int)$tokenRecord['card_id'],
            (int)$tokenRecord['id'],
            (int)$tokenRecord['member_id'],
            $effectiveStatus,
            'public_qr',
            $ip,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );

        // Render minimal, secure public verification view (NO private PII exposed)
        View::render('membership.verify_result', [
            'success' => true,
            'status' => $effectiveStatus,
            'tokenRecord' => [
                'member_id' => $tokenRecord['member_id'] ?? null,
                'category_name' => $tokenRecord['category_name'] ?? null,
                'joined_at' => $tokenRecord['joined_at'] ?? null,
                'expires_at' => $tokenRecord['expires_at'] ?? null,
                'qr_verified_url' => $tokenRecord['qr_verified_url'] ?? null,
            ],
        ]);
    }

    // ------------------------------------------------------------------------
    // PUBLIC NFC VERIFY / SCAN
    // ------------------------------------------------------------------------
    public function publicNfcVerify(string $uid): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $device = $this->nfcModel->findByUid($uid);

        if (!$device) {
            View::render('membership.verify_result', [
                'success' => false,
                'status' => 'not_found',
                'message' => 'NFC Device UID not recognized or inactive.',
            ]);
            return;
        }

        $this->nfcModel->touchLastSeen((int)$device['id']);

        $effectiveStatus = $device['member_status'];
        if (strtotime($device['expires_at']) < time()) {
            $effectiveStatus = 'expired';
        }

        $this->verificationLogModel->log(
            (int)$device['organization_id'],
            null,
            null,
            (int)$device['member_id'],
            $effectiveStatus,
            'nfc_device',
            $ip,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );

        View::render('membership.verify_result', [
            'success' => true,
            'status' => $effectiveStatus,
            'device' => [
                'member_id' => $device['member_id'] ?? null,
                'category_name' => $device['category_name'] ?? null,
                'joined_at' => $device['joined_at'] ?? null,
                'expires_at' => $device['expires_at'] ?? null,
            ],
        ]);
    }
}
