<?php
declare(strict_types=1);

use FoxitiPortal\Controllers\ClientPortalController;

return function (\FoxitiPortal\Core\Router $router): void {
    $router->get('/api/balance', [ClientPortalController::class, 'getAccountBalance']);
    $router->get('/api/login-history', [ClientPortalController::class, 'getLoginHistory']);
    $router->get('/api/service-history', [ClientPortalController::class, 'getServiceHistory']);
    $router->get('/api/provisioning-status', [ClientPortalController::class, 'checkProvisioningStatus']);
    $router->get('/api/orders', [ClientPortalController::class, 'getOrders']);
    $router->get('/api/invoices', [ClientPortalController::class, 'getInvoices']);
    $router->get('/api/tickets', [ClientPortalController::class, 'getTickets']);
    $router->get('/api/products', [ClientPortalController::class, 'getProducts']);
    $router->get('/api/transactions', [ClientPortalController::class, 'getTransactions']);
    $router->post('/api/sms/send', [ClientPortalController::class, 'apiSendSms']);
    $router->post('/api/smpp', [ClientPortalController::class, 'apiSmpp']);
};
