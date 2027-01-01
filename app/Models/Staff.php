<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Staff extends Model
{
    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM staff_members ORDER BY id DESC")->fetchAll();
    }

    public function findByStaffId(string $staffId): ?array
    {
        $stmt = $this->db->query("SELECT * FROM staff_members WHERE staff_id = ?", [$staffId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO staff_members
            (staff_id, full_name, dob, gender, blood_group, nid_passport, mobile, email, present_address, permanent_address, emergency_name, emergency_relationship, emergency_phone, designation, department, date_of_joining, employment_type, highest_degree, previous_experience, skills, bank_name, account_number, routing_number, mobile_banking, document_paths, qr_code_path, barcode_path, pdf_path, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $this->db->query($sql, [
            $data['staff_id'],
            $data['full_name'],
            $data['dob'],
            $data['gender'],
            $data['blood_group'],
            $data['nid_passport'],
            $data['mobile'],
            $data['email'],
            $data['present_address'],
            $data['permanent_address'],
            $data['emergency_name'] ?? null,
            $data['emergency_relationship'] ?? null,
            $data['emergency_phone'] ?? null,
            $data['designation'],
            $data['department'],
            $data['date_of_joining'],
            $data['employment_type'] ?? 'Full-Time',
            $data['highest_degree'] ?? null,
            $data['previous_experience'] ?? null,
            $data['skills'] ?? null,
            $data['bank_name'] ?? null,
            $data['account_number'] ?? null,
            $data['routing_number'] ?? null,
            $data['mobile_banking'] ?? null,
            json_encode($data['document_paths'] ?? []),
            $data['qr_code_path'] ?? null,
            $data['barcode_path'] ?? null,
            $data['pdf_path'] ?? null,
            $data['status'] ?? 'Active'
        ]);

        return (int)$this->db->lastInsertId();
    }
}
