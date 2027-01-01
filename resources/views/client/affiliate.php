<?php
$content = "<h1>Affiliate / Referral Dashboard</h1>";
$content .= "<div class='max-w-5xl mx-auto py-8'>";
$content .= "<div class='grid grid-cols-1 md:grid-cols-3 gap-6 mb-6'>";
$content .= "<div class='bg-blue-50 border border-blue-200 rounded-lg p-6'>";
$content .= "<p class='text-sm text-blue-600 uppercase font-semibold mb-2'>Referral Code</p>";
$content .= "<div class='text-2xl font-mono font-bold text-blue-900'>" . htmlspecialchars($affiliate['referral_code'] ?? '-') . "</div>";
$content .= "</div>";
$content .= "<div class='bg-green-50 border border-green-200 rounded-lg p-6'>";
$content .= "<p class='text-sm text-green-600 uppercase font-semibold mb-2'>Available Balance</p>";
$content .= "<div class='text-2xl font-mono font-bold text-green-900'>$" . number_format((float)($affiliate['balance'] ?? 0), 2) . "</div>";
$content .= "</div>";
$content .= "<div class='bg-gray-50 border border-gray-200 rounded-lg p-6'>";
$content .= "<p class='text-sm text-gray-600 uppercase font-semibold mb-2'>Total Referrals</p>";
$content .= "<div class='text-2xl font-mono font-bold text-gray-900'>" . count($referrals ?? []) . "</div>";
$content .= "</div>";
$content .= "</div>";

$content .= "<div class='bg-white rounded-lg shadow p-6 mb-6'>";
$content .= "<h2 class='text-lg font-bold text-gray-900 mb-4'>Withdraw Balance</h2>";
$content .= "<form action='/affiliate/withdraw' method='POST' class='max-w-md flex gap-2 items-end'>";
$content .= "<input type='hidden' name='csrf_token' value='" . \FoxitiPortal\Security\Csrf::generate() . "'>";
$content .= "<input type='number' name='amount' step='0.01' min='0' placeholder='Amount' class='border rounded px-3 py-2 flex-grow' required>";
$content .= "<button type='submit' class='bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700'>Withdraw</button>";
$content .= "</form>";
$content .= "</div>";

$content .= "<div class='bg-white rounded-lg shadow p-6'>";
$content .= "<h2 class='text-lg font-bold text-gray-900 mb-4'>Referral History</h2>";
if (empty($referrals)):
    $content .= "<p class='text-gray-500'>No referrals yet.</p>";
else:
    $content .= "<table class='w-full text-left border-collapse'>";
    $content .= "<thead class='bg-gray-50'><tr class='border-b'>";
    $content .= "<th class='p-3 text-sm font-medium text-gray-600'>Referred User</th>";
    $content .= "<th class='p-3 text-sm font-medium text-gray-600 text-right'>Commission</th>";
    $content .= "<th class='p-3 text-sm font-medium text-gray-600'>Status</th>";
    $content .= "<th class='p-3 text-sm font-medium text-gray-600'>Date</th>";
    $content .= "</tr></thead><tbody>";
    foreach ($referrals as $r):
        $badge = ($r['status'] ?? 'pending') === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
        $content .= "<tr class='border-b'>";
        $content .= "<td class='p-3 text-gray-800'>" . htmlspecialchars($r['referred_email'] ?? '-') . "</td>";
        $content .= "<td class='p-3 text-gray-800 text-right'>$" . number_format((float)($r['commission_amount'] ?? 0), 2) . "</td>";
        $content .= "<td class='p-3'><span class='inline-block px-2 py-1 rounded text-xs font-medium " . $badge . "'>" . ucfirst($r['status'] ?? 'pending') . "</span></td>";
        $content .= "<td class='p-3 text-gray-500 text-sm'>" . htmlspecialchars($r['created_at'] ?? '') . "</td>";
        $content .= "</tr>";
    endforeach;
    $content .= "</tbody></table>";
endif;
$content .= "</div>";
$content .= "</div>";
require __DIR__ . '/../layouts/app.php';
?>
