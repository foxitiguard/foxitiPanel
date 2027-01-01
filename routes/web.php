<?php
declare(strict_types=1);

use FoxitiPortal\Controllers\AuthController;
use FoxitiPortal\Controllers\ClientPortalController;
use FoxitiPortal\Controllers\CartController;
use FoxitiPortal\Controllers\InvoiceController;
use FoxitiPortal\Controllers\ProductController;
use FoxitiPortal\Controllers\SubscriptionController;
use FoxitiPortal\Controllers\TransactionController;
use FoxitiPortal\Controllers\LandingController;
use FoxitiPortal\Controllers\KycController;
use FoxitiPortal\Controllers\StaffController;
use FoxitiPortal\Controllers\AnalyticsController;
use FoxitiPortal\Controllers\SupportController;
use FoxitiPortal\Controllers\PaymentController;
use FoxitiPortal\Controllers\KnowledgeBaseController;
use FoxitiPortal\Controllers\AffiliateController;
use FoxitiPortal\Controllers\CurrencyController;
use FoxitiPortal\Controllers\MembershipController;
use FoxitiPortal\Controllers\ServerController;
return function (\FoxitiPortal\Core\Router $router): void {
    $router->get('/', [LandingController::class, 'index']);

    $router->get('/kyc', [KycController::class, 'showForm']);
    $router->post('/kyc/submit', [KycController::class, 'submit']);
    $router->get('/admin/kyc', [KycController::class, 'adminIndex']);
    $router->post('/admin/kyc/update', [KycController::class, 'updateStatus']);
    $router->get('/admin/kyc/print/{id}', [KycController::class, 'print']);
    $router->get('/about', [LandingController::class, 'about']);
    $router->get('/services', [LandingController::class, 'services']);
    $router->get('/web-hosting', [LandingController::class, 'webHosting']);
    $router->get('/cloud-pbx', [LandingController::class, 'cloudPbx']);
    $router->get('/business-ip', [LandingController::class, 'businessIp']);
    $router->get('/call-center', [LandingController::class, 'callCenter']);
    $router->get('/cybersecurity', [LandingController::class, 'cybersecurity']);
    $router->get('/bulk-sms', [LandingController::class, 'bulkSms']);
    $router->get('/infrastructure', [LandingController::class, 'infrastructure']);
    $router->get('/domains', [LandingController::class, 'domains']);
    $router->get('/contact', [LandingController::class, 'contact']);
    $router->get('/support', [LandingController::class, 'support']);
    $router->get('/terms', [LandingController::class, 'terms']);
    $router->get('/privacy-policy', [LandingController::class, 'privacyPolicy']);
    $router->get('/refund-policy', [LandingController::class, 'refundPolicy']);
    $router->get('/acceptable-use-policy', [LandingController::class, 'acceptableUsePolicy']);
    $router->get('/sla', [LandingController::class, 'sla']);
    $router->get('/domain-registration-policy', [LandingController::class, 'domainRegistrationPolicy']);
    $router->post('/subscribe', [LandingController::class, 'subscribe']);

    $router->get('/health', function () { echo json_encode(['status'=>'ok','app'=>'FoxitiPortal','time'=>date('c')]); });
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->post('/logout', [AuthController::class, 'logout']);

    $router->get('/client/dashboard', [ClientPortalController::class, 'dashboard']);
    $router->get('/client/profile', [ClientPortalController::class, 'profile']);
    $router->get('/client/organization', [ClientPortalController::class, 'organization']);

    $router->get('/admin/dashboard', [ClientPortalController::class, 'adminDashboard']);
    $router->get('/admin/organizations', [ClientPortalController::class, 'adminOrganizations']);
    $router->get('/admin/clients', [ClientPortalController::class, 'adminClients']);
    $router->get('/admin/products', [ProductController::class, 'index']);
    $router->get('/admin/orders', [ClientPortalController::class, 'adminOrders']);
    $router->get('/admin/product-categories', [ClientPortalController::class, 'adminProductCategories']);
    $router->get('/cart', [CartController::class, 'index']);
    $router->post('/cart/add', [CartController::class, 'add']);
    $router->post('/cart/remove', [CartController::class, 'remove']);
    $router->post('/cart/apply-coupon', [CartController::class, 'applyCoupon']);
    $router->post('/cart/checkout', [CartController::class, 'checkout']);
    $router->get('/invoice/{id}', [InvoiceController::class, 'show']);
    $router->get('/admin/invoices', [ClientPortalController::class, 'adminInvoices']);
    $router->get('/admin/tickets', [ClientPortalController::class, 'adminTickets']);

    $router->get('/transaction/{id}', [TransactionController::class, 'show']);
    $router->post('/transaction/process', [TransactionController::class, 'process']);

    $router->get('/subscriptions', [SubscriptionController::class, 'index']);
    $router->get('/subscription/create/{id}', [SubscriptionController::class, 'create']);
    $router->get('/subscription/{id}', [SubscriptionController::class, 'show']);
    $router->post('/subscription/{id}/cancel', [SubscriptionController::class, 'cancel']);
    $router->post('/subscription/{id}/reactivate', [SubscriptionController::class, 'reactivate']);

    $router->get('/hosting', [ClientPortalController::class, 'adminHosting']);
    $router->get('/hosting/plans', [ClientPortalController::class, 'adminHostingPlans']);
    $router->post('/hosting/order', [ClientPortalController::class, 'createHostingOrder']);
    $router->get('/vps', [ClientPortalController::class, 'adminVPS']);
    $router->get('/vps/plans', [ClientPortalController::class, 'adminVPSPlans']);
    $router->post('/vps/order', [ClientPortalController::class, 'createVPSOrder']);
    $router->get('/admin/domains', [ClientPortalController::class, 'adminDomains']);
    $router->post('/domains/register', [ClientPortalController::class, 'registerDomain']);
    $router->get('/dns-records/{domain_id}', [ClientPortalController::class, 'getDNSRecords']);
    $router->post('/dns-records', [ClientPortalController::class, 'createDNSRecord']);

    $router->get('/reseller', [ClientPortalController::class, 'adminReseller']);
    $router->get('/reseller/plans', [ClientPortalController::class, 'adminResellerPlans']);
    $router->post('/reseller/order', [ClientPortalController::class, 'createResellerOrder']);
    $router->get('/reseller/earnings', [ClientPortalController::class, 'getResellerEarnings']);

    $router->get('/pbx', [ClientPortalController::class, 'pbxDashboard']);
    $router->get('/pbx/extensions', [ClientPortalController::class, 'pbxExtensions']);
    $router->post('/pbx/extensions', [ClientPortalController::class, 'createPbxExtension']);
    $router->get('/pbx/trunks', [ClientPortalController::class, 'pbxTrunks']);
    $router->post('/pbx/trunks', [ClientPortalController::class, 'createPbxTrunk']);
    $router->get('/pbx/call-logs', [ClientPortalController::class, 'pbxCallLogs']);

    $router->get('/domains/registrars', [ClientPortalController::class, 'adminDomainRegistrars']);
    $router->get('/domains/registrars/{id}', [ClientPortalController::class, 'viewDomainRegistrar']);
    $router->post('/domains/registrars', [ClientPortalController::class, 'createDomainRegistrar']);
    $router->post('/domains/register', [ClientPortalController::class, 'registerDomainOrder']);
    $router->get('/domains/my', [ClientPortalController::class, 'myDomains']);
    $router->get('/domains/orders', [ClientPortalController::class, 'getDomainOrders']);

    $router->get('/admin/staff', [StaffController::class, 'adminIndex']);
    $router->get('/admin/staff/create', [StaffController::class, 'createForm']);
    $router->post('/admin/staff/store', [StaffController::class, 'store']);
    $router->get('/staff/verify/{staffId}', [StaffController::class, 'verify']);

    $router->get('/sms/providers', [ClientPortalController::class, 'adminSmsProviders']);
    $router->post('/sms/providers', [ClientPortalController::class, 'createSmsProvider']);
    $router->get('/sms/templates', [ClientPortalController::class, 'adminSmsTemplates']);
    $router->post('/sms/templates', [ClientPortalController::class, 'createSmsTemplate']);
    $router->get('/sms/queue', [ClientPortalController::class, 'adminSmsQueue']);
    $router->post('/sms/queue/{id}/send', [ClientPortalController::class, 'adminSmsQueueSend']);
    $router->get('/sms/history', [ClientPortalController::class, 'clientSmsHistory']);

    $router->get('/admin/audit-logs', [ClientPortalController::class, 'adminAuditLogs']);
    $router->get('/admin/analytics', [AnalyticsController::class, 'adminDashboard']);
    $router->get('/admin/settings', [ClientPortalController::class, 'adminSettings']);
    $router->post('/admin/settings/update', [ClientPortalController::class, 'updateSettings']);

    // Support Ticket Routes
    $router->get('/client/tickets', [SupportController::class, 'index']);
    $router->post('/client/tickets/create', [SupportController::class, 'create']);
    $router->get('/client/tickets/{id}', [SupportController::class, 'view']);

    // Payment Gateway Routes
    $router->post('/payment/process', [PaymentController::class, 'pay']);
    // Knowledge Base Routes
    $router->get('/kb', [KnowledgeBaseController::class, 'index']);
    $router->get('/kb/category/{id}', [KnowledgeBaseController::class, 'category']);
    $router->get('/kb/article/{id}', [KnowledgeBaseController::class, 'article']);
    $router->get('/kb/search', [KnowledgeBaseController::class, 'search']);

    // Affiliate / Referral System
    $router->get('/affiliate', [AffiliateController::class, 'dashboard']);
    $router->post('/affiliate/withdraw', [AffiliateController::class, 'withdraw']);

    // Currency Management
    $router->get('/admin/currencies', [CurrencyController::class, 'adminIndex']);
    $router->post('/admin/currencies/create', [CurrencyController::class, 'store']);
    $router->post('/admin/currencies/{id}/rate', [CurrencyController::class, 'updateRate']);
    $router->post('/admin/currencies/{id}/default', [CurrencyController::class, 'setDefault']);
    $router->post('/admin/currencies/{id}/delete', [CurrencyController::class, 'delete']);

    // Server / Hosting Management
    $router->get('/admin/servers', [ServerController::class, 'adminIndex']);
    $router->post('/admin/servers', [ServerController::class, 'store']);
    $router->post('/admin/servers/{id}/status', [ServerController::class, 'updateStatus']);
    $router->post('/admin/servers/{id}/delete', [ServerController::class, 'delete']);

// Membership routes
$router->get('/admin/membership/dashboard', [MembershipController::class, 'dashboard']);
$router->get('/admin/membership/members', [MembershipController::class, 'membersIndex']);
$router->get('/admin/membership/member/create', [MembershipController::class, 'memberCreateForm']);
$router->post('/admin/membership/member/store', [MembershipController::class, 'memberStore']);
$router->get('/admin/membership/member/{id}/edit', [MembershipController::class, 'memberEditForm']);
$router->post('/admin/membership/member/{id}/update', [MembershipController::class, 'memberUpdate']);
$router->post('/admin/membership/member/{id}/delete', [MembershipController::class, 'memberDelete']);
$router->post('/admin/membership/member/{id}/renew', [MembershipController::class, 'memberRenew']);
$router->get('/admin/membership/categories', [MembershipController::class, 'categoriesIndex']);
$router->post('/admin/membership/category/store', [MembershipController::class, 'categoryStore']);
$router->get('/admin/membership/cards', [MembershipController::class, 'cardsIndex']);
$router->get('/admin/membership/card/{id}/preview', [MembershipController::class, 'cardPreview']);
$router->post('/admin/membership/card/{id}/reprint', [MembershipController::class, 'cardReprint']);
$router->get('/admin/membership/card/{id}/download/{side}', [MembershipController::class, 'cardDownload']);
$router->get('/admin/membership/nfc', [MembershipController::class, 'nfcIndex']);
$router->post('/admin/membership/nfc/register', [MembershipController::class, 'nfcRegister']);
$router->post('/admin/membership/nfc/{id}/disable', [MembershipController::class, 'nfcDisable']);
$router->get('/admin/membership/offers', [MembershipController::class, 'offersIndex']);
$router->post('/admin/membership/partner/store', [MembershipController::class, 'partnerStore']);
$router->post('/admin/membership/offer/store', [MembershipController::class, 'offerStore']);
$router->get('/admin/membership/redemptions', [MembershipController::class, 'redemptionsIndex']);
$router->post('/admin/membership/redemption/record', [MembershipController::class, 'recordRedemption']);
$router->get('/admin/membership/import', [MembershipController::class, 'importForm']);
$router->post('/admin/membership/import/process', [MembershipController::class, 'importProcess']);
$router->get('/admin/membership/verification-logs', [MembershipController::class, 'verificationLogsIndex']);
$router->get('/membership/verify/{token}', [MembershipController::class, 'publicVerify']);
$router->get('/membership/nfc/verify/{uid}', [MembershipController::class, 'publicNfcVerify']);
};
