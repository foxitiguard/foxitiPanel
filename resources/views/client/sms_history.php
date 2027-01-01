<?php
$content = "<h1>SMS History</h1><p>View your sent and received messages.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-5xl mx-auto py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-500 uppercase font-bold">Sent Successfully</p>
            <p class="text-3xl font-bold text-gray-900"><?= $counts['sent'] ?? 0 ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 uppercase font-bold">In Queue</p>
            <p class="text-3xl font-bold text-gray-900"><?= $counts['queued'] ?? 0 ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <p class="text-sm text-gray-500 uppercase font-bold">Failed</p>
            <p class="text-3xl font-bold text-gray-900"><?= $counts['failed'] ?? 0 ?></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-900">Message Logs</h2>
            <button class="btn btn-primary text-sm" onclick="alert('Use the API or Admin panel to send messages in this version.')">Send New SMS</button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">
                            No SMS activity found in your history.
                        </td>
                    </tr>
                    <?php else: foreach ($messages as $m): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?= date('M d, Y H:i', strtotime($m->getCreatedAt())) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                            <?= htmlspecialchars($m->getToNumber()) ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <div class="max-w-md truncate"><?= htmlspecialchars($m->getBody()) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                <?= $m->getStatus() === 'sent' ? 'bg-green-100 text-green-800' :
                                   ($m->getStatus() === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                <?= ucfirst(htmlspecialchars($m->getStatus())) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
