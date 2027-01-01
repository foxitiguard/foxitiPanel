<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipImportJob extends Model
{
    public function create(int $organizationId, string $fileName, int $totalRows): int
    {
        $this->db->query(
            "INSERT INTO membership_import_jobs (organization_id, file_name, total_rows, status) VALUES (?, ?, ?, 'processing')",
            [$organizationId, $fileName, $totalRows]
        );
        return (int)$this->db->lastInsertId();
    }

    public function updateProgress(int $id, int $importedRows, int $failedRows, string $status = 'processing'): void
    {
        $this->db->query(
            "UPDATE membership_import_jobs SET imported_rows = ?, failed_rows = ?, status = ? WHERE id = ?",
            [$importedRows, $failedRows, $status, $id]
        );
    }

    public function addError(int $jobId, int $rowNumber, ?string $hint, array $errors): void
    {
        $this->db->query(
            "INSERT INTO membership_import_errors (import_job_id, row_number, member_id_hint, errors) VALUES (?, ?, ?, ?)",
            [$jobId, $rowNumber, $hint, json_encode($errors)]
        );
    }

    public function getJob(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_import_jobs WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function getErrors(int $jobId): array
    {
        return $this->db->query(
            "SELECT * FROM membership_import_errors WHERE import_job_id = ? ORDER BY row_number ASC",
            [$jobId]
        )->fetchAll();
    }

    public function getRecent(int $organizationId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT * FROM membership_import_jobs WHERE organization_id = ? ORDER BY id DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }
}
