<?php
declare(strict_types=1);

namespace FoxitiPortal\Services;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\MembershipMember;
use FoxitiPortal\Models\MembershipCategory;
use FoxitiPortal\Models\MembershipCard;
use FoxitiPortal\Models\MembershipCardToken;

final class MembershipService
{
    private Database $db;
    private MembershipMember $memberModel;
    private MembershipCategory $categoryModel;
    private MembershipCard $cardModel;
    private MembershipCardToken $tokenModel;
    private CardPdfGenerator $pdfGenerator;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->memberModel = new MembershipMember($db);
        $this->categoryModel = new MembershipCategory($db);
        $this->cardModel = new MembershipCard($db);
        $this->tokenModel = new MembershipCardToken($db);
        $this->pdfGenerator = new CardPdfGenerator();
    }

    public function generateMemberId(): string
    {
        return 'MEM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
    }

    public function generateCardNumber(): string
    {
        return 'FMC-' . date('Y') . '-' . rand(100000, 999999);
    }

    public function generateVerificationToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function issueCardForMember(int $organizationId, int $memberId, string $baseUrl = 'https://portal.foxitiguard.com'): array
    {
        $member = $this->memberModel->find($organizationId, $memberId);
        if (!$member) {
            throw new \InvalidArgumentException("Member not found");
        }

        $existingCard = $this->cardModel->findByMember($organizationId, $memberId);
        $cardNumber = $existingCard ? $existingCard['card_number'] : $this->generateCardNumber();

        $tokenStr = $this->generateVerificationToken();
        $verifyUrl = rtrim($baseUrl, '/') . '/membership/verify/' . $tokenStr;

        if ($existingCard) {
            $cardId = (int)$existingCard['id'];
            $this->tokenModel->revokeByCard($organizationId, $cardId);
        } else {
            $cardId = $this->cardModel->create($organizationId, [
                'member_id' => $memberId,
                'card_number' => $cardNumber,
                'status' => $member['status'] ?? 'active',
                'issued_at' => date('Y-m-d'),
            ]);
        }

        $this->tokenModel->create($organizationId, $cardId, $tokenStr, $verifyUrl, date('Y-m-d H:i:s', strtotime('+5 years')));

        $storageDir = dirname(__DIR__, 2) . '/storage/membership/' . $member['member_id'];
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $qrCodePath = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($verifyUrl);

        $pdfFrontRel = 'storage/membership/' . $member['member_id'] . '/card_front.pdf';
        $pdfBackRel = 'storage/membership/' . $member['member_id'] . '/card_back.pdf';

        $pdfFrontAbs = dirname(__DIR__, 2) . '/' . $pdfFrontRel;
        $pdfBackAbs = dirname(__DIR__, 2) . '/' . $pdfBackRel;

        $cardData = array_merge($member, [
            'card_number' => $cardNumber,
            'verification_url' => $verifyUrl,
            'token' => $tokenStr,
            'qr_code_path' => $qrCodePath,
        ]);

        $this->pdfGenerator->generateFront($cardData, $pdfFrontAbs);
        $this->pdfGenerator->generateBack($cardData, $pdfBackAbs);

        $this->cardModel->updatePaths($organizationId, $cardId, [
            'front_pdf_path' => $pdfFrontRel,
            'back_pdf_path' => $pdfBackRel,
            'qr_code_path' => $qrCodePath,
        ]);

        return [
            'card_id' => $cardId,
            'card_number' => $cardNumber,
            'token' => $tokenStr,
            'verification_url' => $verifyUrl,
            'front_pdf_path' => $pdfFrontRel,
            'back_pdf_path' => $pdfBackRel,
            'qr_code_path' => $qrCodePath,
        ];
    }
}
