<?php
declare(strict_types=1);

namespace FoxitiPortal\Services;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Security\Auth;

final class AuthService
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function register(string $orgName, string $name, string $email, string $password): array
    {
        $pdo = $this->db->pdo();
        $pdo->beginTransaction();
        try {
            $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($orgName));
            $stmt = $pdo->prepare("INSERT INTO organizations (name, slug) VALUES (?, ?)");
            $stmt->execute([$orgName, $slug . '-' . bin2hex(random_bytes(4))]);
            $orgId = (int)$pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO users (organization_id, name, email, password_hash) VALUES (?,?,?,?)");
            $stmt->execute([$orgId, $name, $email, Auth::hashPassword($password)]);
            $userId = (int)$pdo->lastInsertId();

            $pdo->commit();
            return ['organization_id' => $orgId, 'user_id' => $userId];
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function attempt(string $email, string $password): ?array
    {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1", [$email]);
        $user = $stmt->fetch();
        if (!$user || !Auth::verifyPassword($password, $user['password_hash'])) {
            return null;
        }
        $this->db->query("UPDATE users SET last_login_at = NOW() WHERE id = ?", [$user['id']]);
        return $user;
    }
}