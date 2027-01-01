<?php
$content = "<h1>Domain Registrars</h1><p>Manage domain registrars.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Domain Registrars</h2>
            <button class="btn btn-primary" data-modal-open="add-registrar-modal">
                Add Registrar
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">API Endpoint</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Status</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="registrars-table">
                    <tr class="bg-gray-50">
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Registrar Modal -->
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden" id="add-registrar-modal">
        <div class="relative top-[50%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-full max-w-md">
            <div class="bg-white rounded-lg shadow p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Add Domain Registrar</h3>
                <form id="add-registrar-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input type="text" name="name" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">API Endpoint</label>
                        <input type="text" name="api_endpoint" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                        <input type="text" name="api_key" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">API Secret</label>
                        <input type="password" name="api_secret" class="w-full border border-gray-300 rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded p-2">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Timeout (seconds)</label>
                        <input type="number" name="timeout_seconds" class="w-full border border-gray-300 rounded p-2" value="30" min="1">
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Create Registrar</button>
                </form>
                <button class="absolute right-4 top-4 text-gray-400 hover:text-gray-600" data-modal-close="add-registrar-modal">
                    &times;
                </button>
            </div>
        </div>
    </div>
</div>