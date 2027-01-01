<?php
$content = "<h1>SMS Templates</h1><p>Manage SMS message templates.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Create SMS Template</h2>
        <form action="/sms/templates" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Template Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" placeholder="e.g. invoice_reminder" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Template Body</label>
                <textarea name="body" rows="3" class="w-full border rounded p-2" placeholder="Hello {name}, your invoice #{invoice_id} is due." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Template</button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Existing Templates</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">ID</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Body</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($templates)): ?>
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No templates found.</td></tr>
                    <?php else: foreach ($templates as $t): ?>
                    <tr class="border-b border-gray-100">
                        <td class="p-3"><?= htmlspecialchars((string)$t['id']) ?></td>
                        <td class="p-3 font-semibold"><?= htmlspecialchars($t['name']) ?></td>
                        <td class="p-3 text-sm text-gray-600"><?= htmlspecialchars($t['body']) ?></td>
                        <td class="p-3"><span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800"><?= htmlspecialchars($t['status']) ?></span></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
