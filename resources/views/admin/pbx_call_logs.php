<?php
$content = "<h1>PBX Call Logs</h1><p>View FusionPBX call logs.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Call Logs</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Direction</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Duration</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Destination</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Date</th>
                        <th class="p-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="call-logs-table">
                    <tr class="bg-gray-50">
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                        <td class="p-3">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>