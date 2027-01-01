<?php
$content = "<h1>PBX Trunks</h1><p>Manage FusionPBX trunks.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Trunk Management</h2>
            <button class="btn btn-primary" data-modal-open="add-trunk-modal">
                Add Trunk
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Trunk Name</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Type</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Secret</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="trunks-table">
                    <tr class="bg-gray-50">
                        <td class="p-3">—</td>
                        <td class="p-3">No trunks found</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Trunk Modal -->
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden" id="add-trunk-modal">
        <div class="relative top-[50%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-full max-w-md">
            <div class="bg-white rounded-lg shadow p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Add Trunk</h3>
                <form id="add-trunk-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Trunk Name</label>
                        <input type="text" name="trunk_name" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Trunk Type</label>
                        <select name="trunk_type" class="w-full border border-gray-300 rounded p-2" required>
                            <option value="">Select type</option>
                            <option value="sip">SIP</option>
                            <option value="pstn">PSTN</option>
                            <option value="iax">IAX</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Secret</label>
                        <input type="password" name="trunk_secret" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Create Trunk</button>
                </form>
                <button class="absolute right-4 top-4 text-gray-400 hover:text-gray-600" data-modal-close="add-trunk-modal">
                    &times;
                </button>
            </div>
        </div>
    </div>
</div>