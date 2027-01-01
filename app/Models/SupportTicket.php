<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class SupportTicket extends Model
{
    public function createTicket(int $orgId, int $userId, string $subject, string $priority): int
    {
        $this->db->query(
            "INSERT INTO support_tickets (organization_id, user_id, subject, priority) VALUES (?, ?, ?, ?)",
            [$orgId, $userId, $subject, $priority]
        );
        return (int)$this->db->lastInsertId();
    }

    public function addMessage(int $ticketId, int $userId, string $message): void
    {
        $this->db->query(
            "INSERT INTO ticket_messages (ticket_id, user_id, message) VALUES (?, ?, ?)",
            [$ticketId, $userId, $message]
        );
    }

    public function getTicketsByOrg(int $orgId): array
    {
        return $this->db->query(
            "SELECT * FROM support_tickets WHERE organization_id = ? ORDER BY created_at DESC",
            [$orgId]
        )->fetchAll();
    }

    public function getTicketMessages(int $ticketId): array
    {
        return $this->db->query(
            "SELECT * FROM ticket_messages WHERE ticket_id = ? ORDER BY created_at ASC",
            [$ticketId]
        )->fetchAll();
    }
}
