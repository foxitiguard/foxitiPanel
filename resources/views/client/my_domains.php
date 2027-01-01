<?php
$content = "<h1>My Domains</h1><p>Your registered domains.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">My Domains</h2>

        <?php if (empty($domains)): ?>
            <p class="text-gray-500">No domains registered yet.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-lg shadow">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="p-3 text-left text-sm font-medium text-gray-600">Domain</th>
                            <th class="p-3 text-left text-sm font-medium text-gray-600">TLD</th>
                            <th class="p-3 text-left text-sm font-medium text-gray-600">Status</th>
                            <th class="p-3 text-left text-sm font-medium text-gray-600">Registered</th>
                            <th class="p-3 text-left text-sm font-medium text-gray-600">Expires</th>
                            <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($domains as $domain): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="p-3 font-medium"><?= htmlspecialchars($domain['domain_name']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($domain['tld'] ?? 'com') ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs <?= $domain['status'] === 'active' ? 'bg-green-100 text-green-800' : ( $domain['status'] === 'expired' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' ) ?>"><?= htmlspecialchars($domain['status']) ?></span>
                                </td>
                                <td class="p-3"><?= htmlspecialchars($domain['registration_date'] ?? '—') ?></td>
                                <td class="p-3"><?= htmlspecialchars($domain['expiration_date'] ?? '—') ?></td>
                                <td class="p-3">
                                    <a href="/domains/registrar/<?= $domain['id'] ?>" class="btn btn-link text-primary small">Manage</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <a href="/domains/registrars" class="btn btn-secondary mt-4">Add Domain Registrar</a>
        <a href="/domains/register" class="btn btn-link text-primary mt-2">Register New Domain</a>
    </div>
</div>