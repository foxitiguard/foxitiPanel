<?php
$content = "<h1>PBX Dashboard</h1><p>FusionPBX integration management.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">FusionPBX Dashboard</h2>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Extensions</p>
                <p class="text-2xl font-bold text-primary-600" id="ext-count">0</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Trunks</p>
                <p class="text-2xl font-bold text-primary-600" id="trunk-count">0</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Call Logs</p>
                <p class="text-2xl font-bold text-primary-600" id="call-log-count">0</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Conference Rooms</p>
                <p class="text-2xl font-bold text-primary-600" id="conf-room-count">0</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <a href="/pbx/extensions" class="btn btn-primary w-full">Manage Extensions</a>
            <a href="/pbx/trunks" class="btn btn-secondary w-full">Manage Trunks</a>
            <a href="/pbx/call-logs" class="btn btn-link text-primary w-full mt-2">View Call Logs</a>
        </div>
    </div>
</div>