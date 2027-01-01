<?php
$content = "<h1>Transaction Details</h1><p>View payment transaction information.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Transaction #<?= htmlspecialchars((string)($transaction['id'] ?? '')) ?></h2>
                <p class="text-sm text-gray-500">Date: <?= htmlspecialchars((string)($transaction['created_at'] ?? '')) ?></p>
            </div>
            <div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full rounded-full bg-green-100 text-green-800">
                    <?= htmlspecialchars(ucfirst((string)($transaction['status'] ?? 'pending'))) ?>
                </span>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Transaction Details</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Detail</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Type</td>
                        <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars(ucfirst((string)($transaction['gateway'] ?? 'unknown'))) ?></td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Amount</td>
                        <td class="p-3 text-gray-800 text-right">$<?= number_format((float)($transaction['amount'] ?? 0), 2) ?></td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Currency</td>
                        <td class="p-3 text-gray-800 text-right">USD</td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Status</td>
                        <td class="p-3 text-gray-800 text-right">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $transaction['status'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' ?>">
                                <?= htmlspecialchars(ucfirst((string)($transaction['status'] ?? 'pending'))) ?>
                            </span>
                        </td>
                    </tr>
                    <?php if ($transaction['invoice_id']): ?>
                        <tr>
                            <td class="p-3 text-gray-800">Invoice</td>
                            <td class="p-3 text-gray-800 text-right">
                                <a href="/invoice/<?= htmlspecialchars((string)($transaction['invoice_id'] ?? '')) ?>" class="text-blue-600 underline">#<?= htmlspecialchars((string)($transaction['invoice_id'] ?? '')) ?></a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
