<?php

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

class SmsProvider
{
    protected Database $db;

    public ?int $id = null;
    public string $name = '';
    public string $type = 'http';
    public ?string $host = null;
    public ?int $port = null;
    public ?string $api_endpoint = null;
    public ?string $api_key = null;
    public ?string $api_secret = null;
    public ?string $from_number = null;
    public string $status = 'active';
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public static function createTable(): void
    {
        $sql = file_get_contents(__DIR__ . '/../../database/migrations/010_create_sms_tables.sql');
        $pdo = $db->pdo();
        foreach (explode(';', $sql) as $statement) {
            $statement = trim($statement);
            if ($statement !== '') {
                $pdo->exec($statement);
            }
        }
    }

    public static function findById(int $id, Database $db): ?SmsProvider
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM sms_providers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $instance = new static($db);
        $instance->setId((int) $row['id']);
        $instance->setOrganizationId((int) $row['organization_id']);
        $instance->setName((string) $row['name']);
        $instance->setType((string) $row['type']);
        $instance->setHost($row['host'] ?? null);
        $instance->setPort($row['port'] ? (int) $row['port'] : null);
        $instance->setApiEndpoint($row['api_endpoint'] ?? null);
        $instance->setApiKey($row['api_key'] ?? null);
        $instance->setApiSecret($row['api_secret'] ?? null);
        $instance->setFromNumber($row['from_number'] ?? null);
        $instance->setStatus((string) $row['status']);
        $instance->setCreatedAt($row['created_at'] ?? null);
        $instance->setUpdatedAt($row['updated_at'] ?? null);

        return $instance;
    }

    public static function allByOrganization(int $organizationId, Database $db): array
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM sms_providers WHERE organization_id = :org_id ORDER BY name ASC');
        $stmt->execute(['org_id' => $organizationId]);
        $rows = $stmt->fetchAll();

        $providers = [];
        foreach ($rows as $row) {
            $provider = new static($db);
            $provider->setId((int) $row['id']);
            $provider->setOrganizationId((int) $row['organization_id']);
            $provider->setName((string) $row['name']);
            $provider->setType((string) $row['type']);
            $provider->setHost($row['host'] ?? null);
            $provider->setPort($row['port'] ? (int) $row['port'] : null);
            $provider->setApiEndpoint($row['api_endpoint'] ?? null);
            $provider->setApiKey($row['api_key'] ?? null);
            $provider->setApiSecret($row['api_secret'] ?? null);
            $provider->setFromNumber($row['from_number'] ?? null);
            $provider->setStatus((string) $row['status']);
            $provider->setCreatedAt($row['created_at'] ?? null);
            $provider->setUpdatedAt($row['updated_at'] ?? null);
            $providers[] = $provider;
        }

        return $providers;
    }

    public function save(): void
    {
        if ($this->exists()) {
            $this->db->query(
                'UPDATE sms_providers SET organization_id = :org_id, name = :name, type = :type, host = :host, port = :port, api_endpoint = :api_endpoint, api_key = :api_key, api_secret = :api_secret, from_number = :from_number, status = :status, updated_at = NOW() WHERE id = :id',
                [
                    'org_id' => $this->organization_id,
                    'name' => $this->name,
                    'type' => $this->type,
                    'host' => $this->host,
                    'port' => $this->port,
                    'api_endpoint' => $this->api_endpoint,
                    'api_key' => $this->api_key,
                    'api_secret' => $this->api_secret,
                    'from_number' => $this->from_number,
                    'status' => $this->status,
                    'id' => $this->id,
                ]
            );
        } else {
            $this->db->query(
                'INSERT INTO sms_providers (organization_id, name, type, host, port, api_endpoint, api_key, api_secret, from_number, status, created_at, updated_at)
                 VALUES (:org_id, :name, :type, :host, :port, :api_endpoint, :api_key, :api_secret, :from_number, :status, NOW(), NOW())',
                [
                    'org_id' => $this->organization_id,
                    'name' => $this->name,
                    'type' => $this->type,
                    'host' => $this->host,
                    'port' => $this->port,
                    'api_endpoint' => $this->api_endpoint,
                    'api_key' => $this->api_key,
                    'api_secret' => $this->api_secret,
                    'from_number' => $this->from_number,
                    'status' => $this->status,
                ]
            );
            $this->id = (int) $this->db->lastInsertId();
        }
    }

    public function delete(): void
    {
        $this->db->query('DELETE FROM sms_providers WHERE id = :id', ['id' => $this->id]);
    }

    public function exists(): bool
    {
        return $this->id !== null;
    }

    // Organization (no setter exposed publicly; set internally)
    public function setOrganizationId(int $organizationId): void { $this->organization_id = $organizationId; }
    public function getOrganizationId(): int { return $this->organization_id; }

    // Getters and setters
    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function getType(): string { return $this->type; }
    public function setType(string $type): void { $this->type = $type; }

    public function getHost(): ?string { return $this->host; }
    public function setHost(?string $host): void { $this->host = $host; }

    public function getPort(): ?int { return $this->port; }
    public function setPort(?int $port): void { $this->port = $port; }

    public function getApiEndpoint(): ?string { return $this->api_endpoint; }
    public function setApiEndpoint(?string $api_endpoint): void { $this->api_endpoint = $api_endpoint; }

    public function getApiKey(): ?string { return $this->api_key; }
    public function setApiKey(?string $api_key): void { $this->api_key = $api_key; }

    public function getApiSecret(): ?string { return $this->api_secret; }
    public function setApiSecret(?string $api_secret): void { $this->api_secret = $api_secret; }

    public function getFromNumber(): ?string { return $this->from_number; }
    public function setFromNumber(?string $from_number): void { $this->from_number = $from_number; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getCreatedAt(): ?string { return $this->created_at; }
    public function setCreatedAt(?string $created_at): void { $this->created_at = $created_at; }

    public function getUpdatedAt(): ?string { return $this->updated_at; }
    public function setUpdatedAt(?string $updated_at): void { $this->updated_at = $updated_at; }
}
