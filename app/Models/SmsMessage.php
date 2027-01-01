<?php

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

class SmsMessage
{
    protected Database $db;

    public ?int $id = null;
    public int $organization_id;
    public ?int $provider_id = null;
    public ?string $from_number = null;
    public string $to_number = '';
    public string $body = '';
    public string $status = 'queued';
    public ?string $gateway_message_id = null;
    public ?string $error_message = null;
    public ?string $sent_at = null;
    public ?string $delivered_at = null;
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

    public static function findById(int $id, Database $db): ?SmsMessage
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM sms_messages WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $instance = new static($db);
        $instance->setId((int) $row['id']);
        $instance->setOrganizationId((int) $row['organization_id']);
        $instance->setProviderId($row['provider_id'] ? (int) $row['provider_id'] : null);
        $instance->setFromNumber($row['from_number'] ?? null);
        $instance->setToNumber((string) $row['to_number']);
        $instance->setBody((string) $row['body']);
        $instance->setStatus((string) $row['status']);
        $instance->setGatewayMessageId($row['gateway_message_id'] ?? null);
        $instance->setErrorMessage($row['error_message'] ?? null);
        $instance->setSentAt($row['sent_at'] ?? null);
        $instance->setDeliveredAt($row['delivered_at'] ?? null);
        $instance->setCreatedAt($row['created_at'] ?? null);
        $instance->setUpdatedAt($row['updated_at'] ?? null);

        return $instance;
    }

    public static function allByOrganization(int $organizationId, Database $db): array
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM sms_messages WHERE organization_id = :org_id ORDER BY created_at DESC LIMIT 200');
        $stmt->execute(['org_id' => $organizationId]);
        $rows = $stmt->fetchAll();

        $messages = [];
        foreach ($rows as $row) {
            $message = new static($db);
            $message->setId((int) $row['id']);
            $message->setOrganizationId((int) $row['organization_id']);
            $message->setProviderId($row['provider_id'] ? (int) $row['provider_id'] : null);
            $message->setFromNumber($row['from_number'] ?? null);
            $message->setToNumber((string) $row['to_number']);
            $message->setBody((string) $row['body']);
            $message->setStatus((string) $row['status']);
            $message->setGatewayMessageId($row['gateway_message_id'] ?? null);
            $message->setErrorMessage($row['error_message'] ?? null);
            $message->setSentAt($row['sent_at'] ?? null);
            $message->setDeliveredAt($row['delivered_at'] ?? null);
            $message->setCreatedAt($row['created_at'] ?? null);
            $message->setUpdatedAt($row['updated_at'] ?? null);
            $messages[] = $message;
        }

        return $messages;
    }

    public static function countByStatus(int $organizationId, Database $db): array
    {
        $pdo = $db->pdo();
        $stmt = $pdo->prepare(
            'SELECT status, COUNT(*) as cnt FROM sms_messages WHERE organization_id = :org_id GROUP BY status'
        );
        $stmt->execute(['org_id' => $organizationId]);
        $rows = $stmt->fetchAll();

        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['cnt'];
        }

        return $counts;
    }

    public function save(): void
    {
        if ($this->exists()) {
            $this->db->query(
                'UPDATE sms_messages SET provider_id = :provider_id, from_number = :from_number, to_number = :to_number, body = :body, status = :status, gateway_message_id = :gateway_message_id, error_message = :error_message, sent_at = :sent_at, delivered_at = :delivered_at, updated_at = NOW() WHERE id = :id',
                [
                    'id' => $this->id,
                    'provider_id' => $this->provider_id,
                    'from_number' => $this->from_number,
                    'to_number' => $this->to_number,
                    'body' => $this->body,
                    'status' => $this->status,
                    'gateway_message_id' => $this->gateway_message_id,
                    'error_message' => $this->error_message,
                    'sent_at' => $this->sent_at,
                    'delivered_at' => $this->delivered_at,
                ]
            );
        } else {
            $this->db->query(
                'INSERT INTO sms_messages (organization_id, provider_id, from_number, to_number, body, status, gateway_message_id, error_message, sent_at, delivered_at, created_at, updated_at)
                 VALUES (:org_id, :provider_id, :from_number, :to_number, :body, :status, :gateway_message_id, :error_message, :sent_at, :delivered_at, NOW(), NOW())',
                [
                    'org_id' => $this->organization_id,
                    'provider_id' => $this->provider_id,
                    'from_number' => $this->from_number,
                    'to_number' => $this->to_number,
                    'body' => $this->body,
                    'status' => $this->status,
                    'gateway_message_id' => $this->gateway_message_id,
                    'error_message' => $this->error_message,
                    'sent_at' => $this->sent_at,
                    'delivered_at' => $this->delivered_at,
                ]
            );
            $this->id = (int) $this->db->lastInsertId();
        }
    }

    public function delete(): void
    {
        $this->db->query('DELETE FROM sms_messages WHERE id = :id', ['id' => $this->id]);
    }

    public function exists(): bool
    {
        return $this->id !== null;
    }

    // Organization (set internally)
    public function setOrganizationId(int $organizationId): void { $this->organization_id = $organizationId; }
    public function getOrganizationId(): int { return $this->organization_id; }

    // Getters and setters
    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getProviderId(): ?int { return $this->provider_id; }
    public function setProviderId(?int $provider_id): void { $this->provider_id = $provider_id; }

    public function getFromNumber(): ?string { return $this->from_number; }
    public function setFromNumber(?string $from_number): void { $this->from_number = $from_number; }

    public function getToNumber(): string { return $this->to_number; }
    public function setToNumber(string $to_number): void { $this->to_number = $to_number; }

    public function getBody(): string { return $this->body; }
    public function setBody(string $body): void { $this->body = $body; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getGatewayMessageId(): ?string { return $this->gateway_message_id; }
    public function setGatewayMessageId(?string $gateway_message_id): void { $this->gateway_message_id = $gateway_message_id; }

    public function getErrorMessage(): ?string { return $this->error_message; }
    public function setErrorMessage(?string $error_message): void { $this->error_message = $error_message; }

    public function getSentAt(): ?string { return $this->sent_at; }
    public function setSentAt(?string $sent_at): void { $this->sent_at = $sent_at; }

    public function getDeliveredAt(): ?string { return $this->delivered_at; }
    public function setDeliveredAt(?string $delivered_at): void { $this->delivered_at = $delivered_at; }

    public function getCreatedAt(): ?string { return $this->created_at; }
    public function setCreatedAt(?string $created_at): void { $this->created_at = $created_at; }

    public function getUpdatedAt(): ?string { return $this->updated_at; }
    public function setUpdatedAt(?string $updated_at): void { $this->updated_at = $updated_at; }
}
