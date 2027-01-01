<?php
ob_start();
?>
<div class="membership-verify-result" style="max-width: 500px; margin: 2rem auto; padding: 2rem; text-align: center; background: white; border-radius: 8px; border: 1px solid #e2e8f0;">

    <?php
$record = $tokenRecord ?? ($device ?? []);
$st = $status ?? 'unknown';
?>
<?php if ($success): ?>
    <div style="margin-bottom: 20px;">
        <h2 style="color: #166534;">Verification Successful</h2>
        <p style="font-size: 18px;">Member <?php echo htmlspecialchars($record['member_id'] ?? 'unknown'); ?></p>
    </div>

    <div style="background: #f8fafc; padding: 20px; border-radius: 6px; margin: 20px 0;">
        <p><strong>Status:</strong> <span style="color: <?php echo $st === 'active' ? '#166534' : ($st === 'expired' ? '#92400e' : '#dc2626'); ?>; font-weight: bold;">
            <?php echo htmlspecialchars($st); ?></span></p>
        <p><strong>Validity:</strong> From <?php echo !empty($record['joined_at']) ? date('M d, Y', strtotime($record['joined_at'])) : 'N/A'; ?> to <?php echo !empty($record['expires_at']) ? date('M d, Y', strtotime($record['expires_at'])) : 'N/A'; ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($record['category_name'] ?? 'N/A'); ?></p>

        <?php if (!empty($record['qr_verified_url'])): ?>
        <p><strong>Secure Verification URL:</strong> <a href="<?php echo htmlspecialchars($record['qr_verified_url']); ?>" target="_blank" style="color: #2563eb; word-break: break-all;">
            View Verification Details</a></p>
        <?php endif; ?>
    </div>

    <?php else: ?>
    <h2 style="color: #dc2626;">Verification Failed</h2>
    <p style="margin-bottom: 20px;"><?php echo htmlspecialchars($message ?? 'Invalid, expired or revoked membership verification token.'); ?></p>
    <?php endif; ?>

</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
