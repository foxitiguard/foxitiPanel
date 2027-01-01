<?php
$content = "<h1>DNS Records</h1><p>Manage DNS records for a domain.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">DNS Records</h2>

        <?php if (empty($records)): ?>
            <div class="bg-gray-50 rounded-lg p-6 text-center">
                <p class="text-gray-500 text-sm">No DNS records found.</p>
            </div>
        <?php else: ?>
            <table class="w-full text-left border-collapse mb-6">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Type</th>
                        <th class="p-3 text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-sm font-medium text-gray-600">Value</th>
                        <th class="p-3 text-sm font-medium text-gray-600">Priority</th>
                        <th class="p-3 text-sm font-medium text-gray-600">TTL</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800"><?= htmlspecialchars($record['type'] ?? 'A') ?></td>
                        <td class="p-3 text-gray-800"><?= htmlspecialchars($record['name'] ?? '') ?></td>
                        <td class="p-3 text-gray-800"><?= htmlspecialchars($record['value'] ?? '') ?></td>
                        <td class="p-3 text-gray-500 text-sm text-right">
                            <?= $record['priority'] ?? '' ?>
                        </td>
                        <td class="p-3 text-gray-500 text-sm text-right">
                            <?= $record['ttl'] ?? 3600 ?>
                        </td>
                        <td class="p-3 text-gray-400 text-right">
                            <a href="/dns-records/edit/<?= $record['id'] ?>" class="text-blue-600 text-sm underline">Edit</a>
                            <form method="POST" action="/dns-records/delete/<?= $record['id'] ?>" style="display:inline" onsubmit="return confirm('Are you sure?');">
                                <button type="submit" class="text-red-600 text-sm underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="mb-4">
            <button onclick="openAddModal()" class="btn btn-primary">Add New Record</button>
        </div>

        <div id="addRecordModal" class="fixed inset-0 bg-black/50 backdrop-bl-sm invisible opacity-0 transition-items dur-300">
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-lg p-6 w-full max-w-lg shadow-xl opacity-0 invisible transition-opacity dur-300">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900">Add DNS Record</h3>
                    <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700">×</button>
                </div>
                <form method="POST" action="/dns-records">
                    <input type="hidden" name="domain_id" value="<?= $domainId ?? '' ?>">
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Record Type</label>
                            <select name="type" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm">
                                <option value="A">A</option>
                                <option value="CNAME">CNAME</option>
                                <option value="MX">MX</option>
                                <option value="TXT">TXT</option>
                                <option value="NS">NS</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" placeholder="www or @">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Value</label>
                            <input type="text" name="value" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" placeholder="IP address or target">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Priority</label>
                            <input type="number" name="priority" min="0" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">TTL</label>
                            <input type="number" name="ttl" min="1" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="3600">
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" onclick="closeAddModal()" class="btn">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Record</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    const modal = document.getElementById('addRecordModal');
    modal.classList.remove('invisible', 'opacity-0');
    modal.classList.add('visible', 'opacity-100');
}

function closeAddModal() {
    const modal = document.getElementById('addRecordModal');
    modal.classList.add('invisible', 'opacity-0');
    modal.classList.remove('visible', 'opacity-100');
}
</script>