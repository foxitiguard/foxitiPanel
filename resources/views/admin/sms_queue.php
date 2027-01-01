<?php
$content = "<h1>SMS Queue</h1><p>Manage pending bulk SMS messages.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-5xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Outgoing SMS Queue</h2>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">Pending: <?= count(array_filter($queue, fn($q) => $q['status'] === 'pending')) ?></span>
                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">Sent: <?= count(array_filter($queue, fn($q) => $q['status'] === 'sent')) ?></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">ID</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">To Number</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Message</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Scheduled</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Status</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($queue)): ?>
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Queue is empty.</td></tr>
                    <?php else: foreach ($queue as $q): ?>
                    <tr class="border-b border-gray-100">
                        <td class="p-3"><?= htmlspecialchars((string)$q['id']) ?></td>
                        <td class="p-3 font-mono"><?= htmlspecialchars($q['to_number']) ?></td>
                        <td class="p-3 text-sm text-gray-600">
                            <div class="truncate max-w-xs" title="<?= htmlspecialchars($q['body'] ?? '') ?>">
                                <?= htmlspecialchars($q['body'] ?? '') ?>
                            </div>
                        </td>
                        <td class="p-3 text-sm"><?= htmlspecialchars($q['scheduled_at'] ?? 'Immediate') ?></td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs rounded <?= $q['status'] === 'sent' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                <?= htmlspecialchars($q['status']) ?>
                            </span>
                        </td>
                        <td class="p-3">
                            <?php if ($q['status'] === 'pending'): ?>
                            <form action="/sms/queue/<?= $q['id'] ?>/send" method="POST">
                                <button type="submit" class="text-primary-600 hover:text-primary-900 font-medium text-sm">Send Now</button>
                            </form>
                            <?php else: ?>
                            <span class="text-gray-400 text-sm italic">Sent at <?= date('H:i', strtotime($q['sent_at'])) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
