<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\SupportTicket;
use FoxitiPortal\Security\Auth;

final class SupportController
{
    private SupportTicket $ticketModel;

    public function __construct()
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->ticketModel = new SupportTicket($db);
    }

    public function index(): void
    {
        $tickets = $this->ticketModel->getTicketsByOrg(Auth::organizationId());
        View::render('client.tickets', ['tickets' => $tickets]);
    }

    public function create(): void
    {
        $this->ticketModel->createTicket(
            Auth::organizationId(),
            Auth::userId(),
            $_POST['subject'],
            $_POST['priority']
        );
        header('Location: /client/tickets');
        exit;
    }

    public function view(int $ticketId): void
    {
        $messages = $this->ticketModel->getTicketMessages($ticketId);
        View::render('client.ticket_view', ['messages' => $messages, 'ticketId' => $ticketId]);
    }
}
