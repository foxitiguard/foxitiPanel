<?php
$content = "<h1>Domains</h1><p>Manage domains for your organization.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Domains</h2>

        <div class="mb-4">
            <button onclick="openRegisterModal()" class="btn btn-primary mb-3">Register New Domain</button>
        </div>

        <table class="w-full text-left border-collapse mb-6">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3 text-sm font-medium text-gray-600">Domain Name</th>
                    <th class="p-3 text-sm font-medium text-gray-600">TLD</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Status</th>
                    <th class="p-3 text-sm font-medium text-gray-600 text-right">DNS Records</th>
                    <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($domains as $domain): ?>
                <tr class="border-b">
                    <td class="p-3 text-gray-800"><?= htmlspecialchars($domain['name'] ?? '') ?></td>
                    <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars($domain['tld'] ?? '') ?></td>
                    <td class="p-3 text-gray-400 text-sm">
                        <?= $domain['status'] === 'active' ? 'Active' : ($domain['status'] === 'pending' ? 'Pending' : 'Expired') ?>
                    </td>
                    <td class="p-3 text-gray-400 text-sm text-right">
                        <a href="/dns-records/<?= $domain['id'] ?>" class="text-blue-600 text-sm underline">Manage Records</a>
                    </td>
                    <td class="p-3 text-gray-400 text-right">
                        <form method="POST" action="/domains/delete/<?= $domain['id'] ?>" style="display:inline" onsubmit="return confirm('Are you sure?');">
                            <button type="submit" class="text-red-600 text-sm underline">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Register Modal -->
<div id="registerModal" class="fixed inset-0 bg-black/50 backdrop-bl-sm invisible opacity-0 transition-items dur-300">
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-lg p-6 w-full max-w-lg shadow-xl opacity-0 invisible transition-opacity dur-300">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">Register New Domain</h3>
            <button onclick="closeRegisterModal()" class="text-gray-500 hover:text-gray-700">×</button>
        </div>
        <form method="POST" action="/domains/register">
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Domain Name</label>
                    <input type="text" name="domain_name" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" placeholder="example">
                </div>
                <div class="flex items-center">
                    <label class="text-sm font-medium text-gray-700">TLD</label>
                    <select name="tld" class="ml-2 mt-1 block rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm">
                        <option value="com">com</option>
                        <option value="net">net</option>
                        <option value="org">org</option>
                        <option value="io">io</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeRegisterModal()" class="btn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Register Domain</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openRegisterModal() {
    const modal = document.getElementById('registerModal');
    modal.classList.remove('invisible', 'opacity-0');
    modal.classList.add('visible', 'opacity-100');
}

function closeRegisterModal() {
    const modal = document.getElementById('registerModal');
    modal.classList.add('invisible', 'opacity-0');
    modal.classList.remove('visible', 'opacity-100');
}
</script>