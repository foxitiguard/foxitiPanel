<?php
$content = "<h1>Reseller Dashboard</h1><p>Reseller partner program management.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Reseller Dashboard</h2>

        <!-- Earnings Summary -->
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-700 mb-4">Earnings Summary</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total Earnings</p>
                    <p class="text-2xl font-bold text-green-600" id="total-earnings">$0.00</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">Pending Earnings</p>
                    <p class="text-2xl font-bold text-yellow-600" id="pending-earnings">$0.00</p>
                </div>
            </div>
        </div>

        <!-- Active Plans -->
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-700 mb-4">Active Reseller Plans</h3>
            <p>No active reseller plans found.</p>
            <a href="/reseller/plans" class="btn btn-primary mt-3">Manage Plans</a>
        </div>

        <!-- Recent Orders -->
        <div>
            <h3 class="text-lg font-medium text-gray-700 mb-4">Recent Orders</h3>
            <p>No recent orders found.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fetch earnings summary
    fetch('/api/reseller/earnings')
        .then(response => response.json())
        .then(data => {
            document.getElementById('total-earnings').textContent = '$' + data.total_earnings.toFixed(2);
            document.getElementById('pending-earnings').textContent = '$' + data.pending_earnings.toFixed(2);
        })
        .catch(error => console.error('Error fetching earnings:', error));
});
</script>