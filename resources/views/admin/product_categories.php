<?php
$content = "<h1>Product Categories</h1><p>Manage product categories and plans.</p>";
require __DIR__ . '/../../../../../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Product Categories</h2>

            <div class="mb-4">
                <a href="#" class="inline-flex items-center px-4 py-2 bg-primary-red text-white text-sm font-medium rounded-md hover:bg-primary-red/90 transition-colors">
                    Add New Category
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </a>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3 text-sm font-medium text-gray-600">Name</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Slug</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Products</th>
                        <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-3 text-gray-800">Web Hosting</td>
                        <td class="p-3 text-gray-800 text-right">web-hosting</td>
                        <td class="p-3 text-gray-800 text-right">12</td>
                        <td class="p-3 text-gray-400 text-right">
                            <a href="#" class="text-blue-600 text-sm underline">Edit</a>
                            <a href="#" class="text-red-600 text-sm ml-2 underline">Delete</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-3 text-gray-500 text-center" colspan="4">No categories found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Pricing Plans</h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="bg-gray-50 rounded-lg p-6 border h-full">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Plan <?= $i ?></h3>
                        <p class="text-gray-500 text-sm mb-4">Monthly billing cycle</p>
                        <div class="space-y-2">
                            <span class="text-gray-400 text-xs">$<?= number_format(10 + $i * 10, 2) ?></span>
                            <span class="text-gray-400 text-xs">Setup: $<?= number_format(5 + $i * 5, 2) ?></span>
                        </div>
                        <a href="#" class="mt-auto inline-block text-primary-red text-sm font-medium">Configure</a>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
