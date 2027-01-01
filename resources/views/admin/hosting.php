<?php
$content = "<h1>Hosting</h1><p>Manage hosting services.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Hosting</h2>

        <div class="mb-4">
            <a href="/hosting/plans" class="btn btn-primary mb-2">Manage Plans</a>
            <a href="/hosting/order" class="btn">Order Hosting</a>
        </div>

        <h3 class="text-lg font-semibold mb-4">Active Hosting Orders</h3>

        <table class="w-full text-left border-collapse mb-6">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3 text-sm font-medium text-gray-600">Order</th>
                    <th class="p-3 text-sm font-medium text-gray-600">User</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Plan</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Status</th>
                    <th class="p-3 text-sm font-medium text-gray-600 text-right">Created</th>
                    <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hostingOrders as $order): ?>
                <tr class="border-b">
                    <td class="p-3 text-gray-800">#<?= $order['id'] ?></td>
                    <td class="p-3 text-gray-500 text-sm"><?= htmlspecialchars($order['user_name'] ?? '') ?></td>
                    <td class="p-3 text-gray-500 text-sm"><?= htmlspecialchars($order['plan_name'] ?? '') ?></td>
                    <td class="p-3 text-gray-400 text-sm">
                        <?= $order['status'] === 'active' ? 'Active' : ($order['status'] === 'suspended' ? 'Suspended' : 'Cancelled') ?>
                    </td>
                    <td class="p-3 text-gray-500 text-sm text-right"><?= htmlspecialchars($order['start_date'] ?? '') ?></td>
                    <td class="p-3 text-gray-400 text-right">
                        <a href="/hosting/order/<?= $order['id'] ?>" class="text-blue-600 text-sm inline">Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>