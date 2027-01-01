<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-verification-logs">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Verification Logs</h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Members</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Date</th>
                    <th style="padding: 10px;">Type</th>
                    <th style="padding: 10px;">Member ID</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): foreach ($logs as $log): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;"><?php echo date('M d, Y H:i', strtotime($log['created_at'])); ?></td>
                    <td style="padding: 10px; font-size: 12px;">
                        <?php echo htmlspecialchars($log['action']); ?>
                    </td>
                    <td style="padding: 10px; font-weight: bold;">
                        <?php echo htmlspecialchars($log['member_id'] ?? $log['card_id']); ?>
                    </td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo $log['status'] === 'active' ? '#dcfce7;' : ($log['status'] === 'expired' ? '#fef3c7;' : '#fee2e2'); ?>; color: <?php echo $log['status'] === 'active' ? '#166534;' : ($log['status'] === 'expired' ? '#92400e;' : '#991b1b'); ?>">
                            <?php echo htmlspecialchars($log['status']); ?>
                        </span>
                    </td>
                    <td style="padding: 10px; font-size: 12px;"><?php echo htmlspecialchars($log['ip'] ?? 'unknown'); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No verification logs found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
