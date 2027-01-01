<?php
declare(strict_types=1);

namespace FoxitiPortal\Security;

final class Rbac
{
    private \PDO $pdo;
    private array $cache = [];

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function userHasPermission(int $userId, string $permission): bool
    {
        if (isset($this->cache[$userId][$permission])) {
            return $this->cache[$userId][$permission];
        }
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM user_roles ur
             JOIN role_permissions rp ON rp.role_id = ur.role_id
             JOIN permissions p ON p.id = rp.permission_id
             WHERE ur.user_id = ? AND p.slug = ? LIMIT 1"
        );
        $stmt->execute([$userId, $permission]);
        $res = (bool)$stmt->fetchColumn();
        $this->cache[$userId][$permission] = $res;
        return $res;
    }
}