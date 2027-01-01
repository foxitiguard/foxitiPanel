<?php
$content = "<h1>My Subscriptions</h1><p>View and manage your active subscriptions.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">My Subscriptions</h2>

        <?php if (empty($subscriptions)): ?>
            <div class="bg-gray-50 rounded-lg p-6 text-center">
                <p class="text-gray-500 text-sm mb-4">No active subscriptions found.</p>
                <a href="/subscription/create/1" class="btn btn-primary">Subscribe to a Plan</a>
            </div>
        <?php else: ?>
            <table class="w-full text-left border-collapse mb-6">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Plan</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Status</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Started</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Expires</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscriptions as $sub): $status = ucfirst($sub['status']); ?>
                        <tr class="border-b">
                            <td class="p-3 text-gray-800"><?= htmlspecialchars($sub['plan_id'] ?? 'Plan') ?></td>
                            <td class="p-3 text-gray-800 text-right">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $sub['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' ?>">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td class="p-3 text-gray-500 text-sm text-right"><?= htmlspecialchars($sub['created_at'] ?? '') ?></td>
                            <td class="p-3 text-gray-500 text-sm text-right"><?= htmlspecialchars($sub['current_period_end'] ?? '') ?></td>
                            <td class="p-3 text-gray-400 text-right">
                                <?php if ($sub['status'] === 'active'): ?>
                                    <a href="/subscription/<?= $sub['id'] ?>/cancel" class="text-red-600 text-sm underline">Cancel</a>
                                <?php else: ?>
                                    <a href="/subscription/<?= $sub['id'] ?>/reactivate" class="text-green-600 text-sm underline">Reactivate</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div>
            <a href="/admin/product-categories" class="btn">Manage Plans</a>
        </div>
    </div>
</div>
