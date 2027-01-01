<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class FusionPBX extends Model
{
    // Extension management
    public function getExtensions(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM fusionpbx_extensions WHERE organization_id = ? ORDER BY extension ASC",
            [$organizationId]
        )->fetchAll();
    }

    public function createExtension(int $organizationId, string $extension, string $password, string $displayName, ?string $email = null): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO fusionpbx_extensions (organization_id, extension, password, display_name, email, status)
             VALUES (?, ?, ?, ?, ?, 'active')",
            [$organizationId, $extension, $password, $displayName, $email]
        );
        return $db->lastInsertId();
    }

    // Trunk management
    public function getTrunks(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM fusionpbx_trunks WHERE organization_id = ? ORDER BY name ASC",
            [$organizationId]
        )->fetchAll();
    }

    public function createTrunk(int $organizationId, string $name, string $host, int $port = 5060, ?string $username = null, ?string $password = null): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO fusionpbx_trunks (organization_id, name, host, port, username, password, status)
             VALUES (?, ?, ?, ?, ?, ?, 'active')",
            [$organizationId, $name, $host, $port, $username, $password]
        );
        return $db->lastInsertId();
    }

    // Call Logs
    public function getCallLogs(int $organizationId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT * FROM fusionpbx_call_logs WHERE organization_id = ? ORDER BY start_time DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }

    // Ring Groups
    public function getRingGroups(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM fusionpbx_ring_groups WHERE organization_id = ? ORDER BY name ASC",
            [$organizationId]
        )->fetchAll();
    }

    public function createRingGroup(int $organizationId, string $name, string $ringStrategy = 'ring_all'): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO fusionpbx_ring_groups (organization_id, name, ring_strategy, status)
             VALUES (?, ?, ?, 'active')",
            [$organizationId, $name, $ringStrategy]
        );
        return $db->lastInsertId();
    }

    // Conference Rooms
    public function getConferenceRooms(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM fusionpbx_conference_rooms WHERE organization_id = ? ORDER BY name ASC",
            [$organizationId]
        )->fetchAll();
    }

    public function createConferenceRoom(int $organizationId, string $name, string $pin, int $maxMembers = 20): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO fusionpbx_conference_rooms (organization_id, name, pin, max_members, status)
             VALUES (?, ?, ?, ?, 'active')",
            [$organizationId, $name, $pin, $maxMembers]
        );
        return $db->lastInsertId();
    }
}