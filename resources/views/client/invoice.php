<?php
$content = "<h1>Invoice Details</h1><p>View your invoice information.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Invoice #<?= htmlspecialchars((string)($invoice['id'] ?? '')) ?></h2>
                <p class="text-sm text-gray-500">Date: <?= htmlspecialchars((string)($invoice['created_at'] ?? '')) ?></p>
            </div>
            <div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                    <?= htmlspecialchars(ucfirst((string)($invoice['status'] ?? 'unpaid'))) ?>
                </span>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Items</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Description</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <tr class="border-b">
                                <td class="p-3 text-gray-800"><?= htmlspecialchars((string)($item['description'] ?? 'Product Item')) ?></td>
                                <td class="p-3 text-gray-800 text-right">$<?= number_format((float)($item['amount'] ?? 0), 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="p-3 text-center text-gray-500">No items found for this invoice.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end pt-4 border-t">
            <div class="text-right">
                <span class="text-lg font-bold text-gray-900">Total: $<?= number_format((float)($invoice['total'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>
</div>
