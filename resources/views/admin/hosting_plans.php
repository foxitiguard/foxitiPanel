<?php
$content = "<h1>Hosting Plans</h1><p>Manage hosting plans for your organization.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Hosting Plans</h2>

        <div class="mb-4">
            <button onclick="openPlanModal()" class="btn btn-primary mb-3">Add New Plan</button>
        </div>

        <table class="w-full text-left border-collapse mb-6">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3 text-sm font-medium text-gray-600">Name</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Price</th>
                    <th class="p-3 text-sm font-medium text-gray-600">CPU Cores</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Memory (MB)</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Storage (GB)</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Bandwidth (GB)</th>
                    <th class="p-3 text-sm font-medium text-gray-600">Status</th>
                    <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hostingPlans as $plan): ?>
                <tr class="border-b">
                    <td class="p-3 text-gray-800"><?= htmlspecialchars($plan['name'] ?? '') ?></td>
                    <td class="p-3 text-gray-800 text-right">$<?= htmlspecialchars(number_format($plan['price'], 2)) ?></td>
                    <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars($plan['cpu_cores'] ?? '') ?></td>
                    <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars($plan['memory_mb'] ?? '') ?></td>
                    <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars($plan['storage_gb'] ?? '') ?></td>
                    <td class="p-3 text-gray-800 text-right"><?= htmlspecialchars($plan['bandwidth_gb'] ?? '') ?></td>
                    <td class="p-3 text-gray-400 text-sm">
                        <?= $plan['is_active'] ? 'Active' : 'Inactive' ?>
                    </td>
                    <td class="p-3 text-gray-400 text-right">
                        <a href="/hosting/plans/edit/<?= $plan['id'] ?>" class="text-blue-600 text-sm underline">Edit</a>
                        <form method="POST" action="/hosting/plans/delete/<?= $plan['id'] ?>" style="display:inline" onsubmit="return confirm('Are you sure?');">
                            <button type="submit" class="text-red-600 text-sm underline">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Plan Modal -->
<div id="planModal" class="fixed inset-0 bg-black/50 backdrop-bl-sm invisible opacity-0 transition-items dur-300">
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-lg p-6 w-full max-w-lg shadow-xl opacity-0 invisible transition-opacity dur-300">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">Add New Hosting Plan</h3>
            <button onclick="closePlanModal()" class="text-gray-500 hover:text-gray-700">×</button>
        </div>
        <form method="POST" action="/hosting/plans">
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Plan Name</label>
                    <input type="text" name="name" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" placeholder="e.g., Basic Plan">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Price (USD)</label>
                    <input type="number" name="price" step="0.01" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" placeholder="0.00">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">CPU Cores</label>
                    <input type="number" name="cpu_cores" min="1" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="1">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Memory (MB)</label>
                    <input type="number" name="memory_mb" min="256" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="1024">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Storage (GB)</label>
                    <input type="number" name="storage_gb" min="1" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="20">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Bandwidth (GB)</label>
                    <input type="number" name="bandwidth_gb" min="1" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm" value="100">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Status</label>
                    <select name="is_active" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-200 p-2 text-sm shadow-sm">
                        <option value="1" <?= true ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= false ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closePlanModal()" class="btn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Plan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openPlanModal() {
    const modal = document.getElementById('planModal');
    modal.classList.remove('invisible', 'opacity-0');
    modal.classList.add('visible', 'opacity-100');
}

function closePlanModal() {
    const modal = document.getElementById('planModal');
    modal.classList.add('invisible', 'opacity-0');
    modal.classList.remove('visible', 'opacity-100');
}
</script>