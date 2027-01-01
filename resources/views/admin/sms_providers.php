<?php
$content = "<h1>SMS Providers</h1><p>Manage bulk SMS gateways.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">SMS Gateways & Providers</h2>
            <form action="/sms/providers" method="POST" class="flex gap-2">
                <input type="text" name="name" placeholder="Provider Name" class="border rounded p-2 text-sm" required>
                <select name="type" class="border rounded p-2 text-sm">
                    <option value="http">HTTP API</option>
                    <option value="smpp">SMPP 3.4</option>
                </select>
                <input type="text" name="api_endpoint" placeholder="API Endpoint / Host" class="border rounded p-2 text-sm">
                <input type="text" name="from_number" placeholder="From / Sender ID" class="border rounded p-2 text-sm">
                <button type="submit" class="btn btn-primary text-sm">Add Provider</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">ID</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Type</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Endpoint / Host</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Sender ID</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($providers)): ?>
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">No SMS providers configured.</td></tr>
                    <?php else: foreach ($providers as $p): ?>
                    <tr class="border-b border-gray-100">
                        <td class="p-3"><?= htmlspecialchars((string)$p->getId()) ?></td>
                        <td class="p-3 font-semibold"><?= htmlspecialchars($p->getName()) ?></td>
                        <td class="p-3 uppercase"><?= htmlspecialchars($p->getType()) ?></td>
                        <td class="p-3 text-sm text-gray-600"><?= htmlspecialchars($p->getApiEndpoint() ?? $p->getHost() ?? '—') ?></td>
                        <td class="p-3"><?= htmlspecialchars($p->getFromNumber() ?? '—') ?></td>
                        <td class="p-3"><span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800"><?= htmlspecialchars($p->getStatus()) ?></span></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
