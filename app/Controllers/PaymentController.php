<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Services\PaymentGatewayService;

final class PaymentController
{
    private PaymentGatewayService $gatewayService;

    public function __construct()
    {
        $this->gatewayService = new PaymentGatewayService();
    }

    public function pay(): void
    {
        $gateway = $_POST['gateway'] ?? 'sslcommerz';
        $amount = (float)($_POST['amount'] ?? 0);
        $currency = $_POST['currency'] ?? 'BDT';
        $txId = 'TXN-' . time();

        $response = match ($gateway) {
            'sslcommerz' => $this->gatewayService->processSslCommerz($amount, $currency, $txId),
            'bkash' => $this->gatewayService->processBKash($amount, $_POST['mobile'] ?? '', $txId),
            'nagad' => $this->gatewayService->processNagad($amount, $_POST['mobile'] ?? '', $txId),
            'eps' => $this->gatewayService->processEps($amount, $currency, $txId, filter_var($_POST['sandbox'] ?? true, FILTER_VALIDATE_BOOLEAN)),
            default => throw new \InvalidArgumentException('Invalid payment gateway')
        };

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
