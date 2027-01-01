<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class KycSubmission extends Model
{
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->query("SELECT * FROM kyc_submissions WHERE user_id = ? ORDER BY id DESC LIMIT 1", [$userId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO kyc_submissions
            (user_id, account_type, service_types, full_name, mobile, email, nid_passport, dob, father_name, mother_name, company_name, trade_license, e_tin_bin, designation, address_line1, city, postal_code, emergency_contact, service_purpose, declarations, document_paths, digital_signature, status, attempt_count)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $this->db->query($sql, [
            $data['user_id'],
            $data['account_type'],
            json_encode($data['service_types']),
            $data['full_name'],
            $data['mobile'],
            $data['email'],
            $data['nid_passport'],
            $data['dob'],
            $data['father_name'],
            $data['mother_name'],
            $data['company_name'] ?? null,
            $data['trade_license'] ?? null,
            $data['e_tin_bin'] ?? null,
            $data['designation'] ?? null,
            $data['address_line1'],
            $data['city'],
            $data['postal_code'],
            $data['emergency_contact'] ?? null,
            $data['service_purpose'],
            json_encode($data['declarations']),
            json_encode($data['document_paths']),
            $data['digital_signature'],
            $data['status'] ?? 'pending',
            $data['attempt_count'] ?? 1
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->db->query("UPDATE kyc_submissions SET status = ? WHERE id = ?", [$status, $id])->rowCount() > 0;
    }

    public function incrementAttempt(int $userId): int
    {
        $submission = $this->findByUserId($userId);
        $attempts = $submission ? ($submission['attempt_count'] + 1) : 1;
        if ($submission) {
            $this->db->query("UPDATE kyc_submissions SET attempt_count = ? WHERE id = ?", [$attempts, $submission['id']]);
        }
        return $attempts;
    }
}
