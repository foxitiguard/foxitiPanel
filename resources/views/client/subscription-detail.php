<?php
$content = "<h1>Subscription Details</h1><p>View and manage your subscription.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Subscription #<?= htmlspecialchars((string)($subscription['id'] ?? '')) ?></h2>
                <p class="text-sm text-gray-500">Plan ID: <?= htmlspecialchars((string)($subscription['plan_id'] ?? '')) ?></p>
            </div>
            <div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full <?= $subscription['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' ?>">
                    <?= htmlspecialchars(ucfirst($subscription['status'] ?? 'pending')) ?>
                </span>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Subscription Information</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Field</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Status</td>
                        <td class="p-3 text-gray-800 text-right">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $subscription['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' ?>">
                                <?= htmlspecialchars(ucfirst($subscription['status'] ?? 'pending')) ?>
                            </span>
                        </td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Plan ID</td>
                        <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars((string)($subscription['plan_id'] ?? '')) ?></td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Gateway</td>
                        <td class="p-3 text-gray-800 text-right">stripe</td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Currency</td>
                        <td class="p-3 text-gray-800 text-right">USD</td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Created At</td>
                        <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars((string)($subscription['created_at'] ?? '')) ?></td>
                    </tr>
                    <?php if ($subscription['current_period_end']): ?>
                        <tr>
                            <td class="p-3 text-gray-800">Current Period Ends</td>
                            <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars((string)($subscription['current_period_end'] ?? '')) ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td class="p-3 text-gray-800">Current Period Ends</td>
                            <td class="p-3 text-gray-800 text-right">N/A</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end pt-4 border-t">
            <?php if ($subscription['status'] === 'active'): ?>
                <form action="/subscription/<?= $subscription['id'] ?>/cancel" method="post" style="display:inline">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this subscription?');">Cancel Subscription</button>
                </form>
            <?php else: ?>
                <a href="/subscription/<?= $subscription['id'] ?>/reactivate" class="btn btn-primary">Reactivate Subscription</a>
            <?php endif; ?>
            <a href="/subscriptions" class="btn">Back to Subscriptions</a>
        </div>
    </div>
</div>
