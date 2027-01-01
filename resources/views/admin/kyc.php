<?php
$content = "<h1>KYC Management</h1><p>Review and verify client KYC submissions.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-6xl mx-auto py-8">
    <table class="w-full text-left border-collapse mb-6">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="p-3 text-sm font-medium text-gray-600">Client</th>
                <th class="p-3 text-sm font-medium text-gray-600">Account Type</th>
                <th class="p-3 text-sm font-medium text-gray-600">Status</th>
                <th class="p-3 text-sm font-medium text-gray-600 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kycs as $kyc): ?>
            <tr class="border-b">
                <td class="p-3 text-gray-800"><?= htmlspecialchars($kyc['user_email'] ?? '') ?></td>
                <td class="p-3 text-gray-800"><?= ucfirst($kyc['account_type'] ?? '') ?></td>
                <td class="p-3 text-gray-400 text-sm"><?= ucfirst($kyc['status'] ?? 'pending') ?></td>
                <td class="p-3 text-gray-400 text-right">
                    <a href="/admin/kyc/print/<?= $kyc['id'] ?>" class="text-blue-600 text-sm underline">Print</a>
                    <form method="POST" action="/admin/kyc/update" style="display:inline">
                        <select name="status" class="p-1 text-sm">
                            <option value="pending" <?= ($kyc['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="review" <?= ($kyc['status'] ?? '') === 'review' ? 'selected' : '' ?>>Review</option>
                            <option value="verified" <?= ($kyc['status'] ?? '') === 'verified' ? 'selected' : '' ?>>Verified</option>
                            <option value="unverified" <?= ($kyc['status'] ?? '') === 'unverified' ? 'selected' : '' ?>>Unverified</option>
                        </select>
                        <input type="hidden" name="id" value="<?= $kyc['id'] ?>">
                        <button type="submit" class="btn btn-primary text-sm ml-2">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
