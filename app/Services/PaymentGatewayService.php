<?php
declare(strict_types=1);

namespace FoxitiPortal\Services;

final class PaymentGatewayService
{
    public function processSslCommerz(float $amount, string $currency, string $transactionId): array
    {
        // Integration simulation for SSLCommerz Sandbox
        return [
            'gateway' => 'sslcommerz',
            'status' => 'success',
            'redirect_url' => 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php?nonce=' . $transactionId,
            'transaction_id' => $transactionId
        ];
    }

    public function processBKash(float $amount, string $mobileNumber, string $transactionId): array
    {
        // Integration simulation for bKash Merchant API
        return [
            'gateway' => 'bkash',
            'status' => 'success',
            'paymentID' => 'Bkash-' . time(),
            'transaction_id' => $transactionId
        ];
    }

    public function processNagad(float $amount, string $mobileNumber, string $transactionId): array
    {
        // Integration simulation for Nagad Checkout
        return [
            'gateway' => 'nagad',
            'status' => 'success',
            'paymentReferenceId' => 'Nagad-' . time(),
            'transaction_id' => $transactionId
        ];
    }

    public function processEps(float $amount, string $currency, string $transactionId, bool $isSandbox = true): array
    {
        // EPS Gateway Integration (EPS_PHP SDK Standard)
        $baseUrl = $isSandbox ? 'https://sandbox.eps.com.bd/api/v1' : 'https://secure.eps.com.bd/api/v1';

        return [
            'gateway' => 'eps',
            'mode' => $isSandbox ? 'sandbox' : 'production',
            'status' => 'success',
            'gateway_url' => $baseUrl . '/payment/initiate',
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'currency' => $currency
        ];
    }
}
