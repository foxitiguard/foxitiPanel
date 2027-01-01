<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;
use FoxitiPortal\Core\Database;

final class Currency extends Model
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public static function all(Database $db): array
    {
        return $db->query("SELECT * FROM currencies ORDER BY code ASC")->fetchAll();
    }

    public static function findByCode(string $code, Database $db): ?array
    {
        $stmt = $db->query("SELECT * FROM currencies WHERE code = ?", [$code]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $code, string $name, string $symbol, float $rate): int
    {
        $this->db->query(
            "INSERT INTO currencies (code, name, symbol, exchange_rate, is_default) VALUES (?, ?, ?, ?, 0)",
            [$code, $name, $symbol, $rate]
        );
        return (int)$this->db->lastInsertId();
    }

    public function setDefault(int $id): void
    {
        $this->db->query("UPDATE currencies SET is_default = 0");
        $this->db->query("UPDATE currencies SET is_default = 1 WHERE id = ?", [$id]);
    }

    public function updateRate(int $id, float $rate): void
    {
        $this->db->query("UPDATE currencies SET exchange_rate = ? WHERE id = ?", [$rate, $id]);
    }

    public function delete(int $id): void
    {
        $this->db->query("DELETE FROM currencies WHERE id = ? AND is_default = 0", [$id]);
    }
}
