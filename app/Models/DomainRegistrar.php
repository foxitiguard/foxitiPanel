<?php

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

class DomainRegistrar
{
    protected Database $db;

    public ?int $id = null;
    public string $name = '';
    public string $api_endpoint = '';
    public ?string $api_key = null;
    public ?string $api_secret = null;
    public string $status = 'active';
    public int $timeout_seconds = 30;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public static function createTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS domain_registrars (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(191) NOT NULL,
            api_endpoint VARCHAR(255) NOT NULL,
            api_key VARCHAR(255) DEFAULT NULL,
            api_secret VARCHAR(255) DEFAULT NULL,
            status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
            timeout_seconds INT UNSIGNED DEFAULT 30,
            created_at TIMESTAMP NULL DEFAULT NULL,
            updated_at TIMESTAMP NULL DEFAULT NULL,
            UNIQUE KEY `uk_domain_registrars_name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $pdo = $db->pdo();
        $pdo->exec($sql);
    }

    public static function findByName(string $name, Database $db): ?DomainRegistrar
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM domain_registrars WHERE name = :name');
        $stmt->execute(['name' => $name]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $instance = new static($db);
        $instance->setId((int) $row['id']);
        $instance->setName((string) $row['name']);
        $instance->setApiEndpoint((string) $row['api_endpoint']);
        $instance->setApiKey($row['api_key'] ?? null);
        $instance->setApiSecret($row['api_secret'] ?? null);
        $instance->setStatus((string) $row['status']);
        $instance->setTimeoutSeconds((int) $row['timeout_seconds']);
        $instance->setCreatedAt($row['created_at'] ?? null);
        $instance->setUpdatedAt($row['updated_at'] ?? null);

        return $instance;
    }

    public static function allActive(Database $db): array
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM domain_registrars WHERE status = :status');
        $stmt->execute(['status' => 'active']);
        $rows = $stmt->fetchAll();

        $registrars = [];
        foreach ($rows as $row) {
            $registrar = new static($db);
            $registrar->setId((int) $row['id']);
            $registrar->setName((string) $row['name']);
            $registrar->setApiEndpoint((string) $row['api_endpoint']);
            $registrar->setApiKey($row['api_key'] ?? null);
            $registrar->setApiSecret($row['api_secret'] ?? null);
            $registrar->setStatus((string) $row['status']);
            $registrar->setTimeoutSeconds((int) $row['timeout_seconds']);
            $registrar->setCreatedAt($row['created_at'] ?? null);
            $registrar->setUpdatedAt($row['updated_at'] ?? null);
            $registrars[] = $registrar;
        }

        return $registrars;
    }

    public function save(): void
    {
        $pdo = $this->db->getPdo();

        if ($this->exists()) {
            $pdo->prepare('UPDATE domain_registrars SET name = :name, api_endpoint = :api_endpoint, api_key = :api_key, api_secret = :api_secret, status = :status, timeout_seconds = :timeout_seconds, updated_at = NOW() WHERE id = :id')
                ->execute([
                    'name' => $this->name,
                    'api_endpoint' => $this->api_endpoint,
                    'api_key' => $this->api_key,
                    'api_secret' => $this->api_secret,
                    'status' => $this->status,
                    'timeout_seconds' => $this->timeout_seconds,
                    'id' => $this->id,
                ]);
        } else {
            $pdo->prepare('INSERT INTO domain_registrars (name, api_endpoint, api_key, api_secret, status, timeout_seconds, created_at, updated_at) VALUES (:name, :api_endpoint, :api_key, :api_secret, :status, :timeout_seconds, NOW(), NOW())')
                ->execute([
                    'name' => $this->name,
                    'api_endpoint' => $this->api_endpoint,
                    'api_key' => $this->api_key,
                    'api_secret' => $this->api_secret,
                    'status' => $this->status,
                    'timeout_seconds' => $this->timeout_seconds,
                ]);
        }
    }

    public function delete(): void
    {
        $pdo = $this->db->getPdo();
        $pdo->prepare('DELETE FROM domain_registrars WHERE id = :id')->execute(['id' => $this->id]);
    }

    // Getters and setters
    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function getApiEndpoint(): string { return $this->api_endpoint; }
    public function setApiEndpoint(string $api_endpoint): void { $this->api_endpoint = $api_endpoint; }

    public function getApiKey(): ?string { return $this->api_key; }
    public function setApiKey(?string $api_key): void { $this->api_key = $api_key; }

    public function getApiSecret(): ?string { return $this->api_secret; }
    public function setApiSecret(?string $api_secret): void { $this->api_secret = $api_secret; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getTimeoutSeconds(): int { return $this->timeout_seconds; }
    public function setTimeoutSeconds(int $timeout_seconds): void { $this->timeout_seconds = $timeout_seconds; }

    public function getCreatedAt(): ?string { return $this->created_at; }
    public function setCreatedAt(?string $created_at): void { $this->created_at = $created_at; }

    public function getUpdatedAt(): ?string { return $this->updated_at; }
    public function setUpdatedAt(?string $updated_at): void { $this->updated_at = $updated_at; }
}