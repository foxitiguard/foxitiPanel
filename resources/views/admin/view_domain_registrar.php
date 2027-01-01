<?php
$content = "<h1>View Domain Registrar</h1><p>View details for a domain registrar.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-2xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Domain Registrar Details</h2>

        <?php if ($domainRegistrar): ?>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-lg font-bold text-primary-600"><?= htmlspecialchars($domainRegistrar->getName() ?? '') ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-2 py-1 rounded text-sm <?= $domainRegistrar->getStatus() === 'active' ? 'bg-green-100 text-green-800' : ( $domainRegistrar->getStatus() === 'inactive' ? 'bg-gray-200 text-gray-700' : 'bg-yellow-100 text-orange-700' ) ?>">
                        <?= htmlspecialchars($domainRegistrar->getStatus() ?? '') ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">API Endpoint</p>
                    <p class="text-sm text-gray-400 truncate max-w-xs"><?= htmlspecialchars($domainRegistrar->getApiEndpoint() ?? '') ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Timeout</p>
                    <p class="text-sm text-gray-400"><?= $domainRegistrar->getTimeoutSeconds() ?? '' ?>s</p>
                </div>
            </div>

            <?php if ($domainRegistrar->getApiKey()): ?>
                <div>
                    <p class="text-sm text-gray-500">API Key</p>
                    <p class="text-xs text-gray-400 truncate">••••••••••••••••</p>
                </div>
            <?php endif; ?>

            <?php if ($domainRegistrar->getApiSecret()): ?>
                <div>
                    <p class="text-sm text-gray-500">API Secret</p>
                    <p class="text-xs text-gray-400 truncate">••••••••••••••••</p>
                </div>
            <?php endif; ?>

            <p class="text-sm text-gray-500">Created</p>
            <p class="text-sm text-gray-400"><?= $domainRegistrar->getCreatedAt() ? htmlspecialchars($domainRegistrar->getCreatedAt()) : '—' ?></p>

            <p class="text-sm text-gray-500">Updated</p>
            <p class="text-sm text-gray-400"><?= $domainRegistrar->getUpdatedAt() ? htmlspecialchars($domainRegistrar->getUpdatedAt()) : '—' ?></p>

            <div class="mt-6">
                <a href="/domains/registrars" class="btn btn-secondary">Back to Registrars</a>
                <a href="/domains/register" class="btn btn-link text-primary ml-2">Register Domain</a>
            </div>
        <?php else: ?>
            <p class="text-gray-500">Domain registrar not found.</p>
            <a href="/domains/registrars" class="btn btn-secondary">Back to Registrars</a>
        <?php endif; ?>
    </div>
</div>