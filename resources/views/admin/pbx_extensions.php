<?php
$content = "<h1>PBX Extensions</h1><p>Manage FusionPBX extensions.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Extension Management</h2>
            <button class="btn btn-primary" data-modal-open="add-extension-modal">
                Add Extension
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Extension</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Secret</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="extensions-table">
                    <tr class="bg-gray-50">
                        <td class="p-3">—</td>
                        <td class="p-3">No extensions found</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Extension Modal -->
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden" id="add-extension-modal">
        <div class="relative top-[50%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-full max-w-md">
            <div class="bg-white rounded-lg shadow p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Add Extension</h3>
                <form id="add-extension-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Extension Number</label>
                        <input type="text" name="ext_number" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Extension Name</label>
                        <input type="text" name="ext_name" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Secret</label>
                        <input type="password" name="ext_secret" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Create Extension</button>
                </form>
                <button class="absolute right-4 top-4 text-gray-400 hover:text-gray-600" data-modal-close="add-extension-modal">
                    &times;
                </button>
            </div>
        </div>
    </div>
</div>