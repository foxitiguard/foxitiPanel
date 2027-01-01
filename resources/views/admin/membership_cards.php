<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-cards">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Issued Membership Cards</h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Members</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Card Number</th>
                    <th style="padding: 10px;">Member</th>
                    <th style="padding: 10px;">Category</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Issued</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cards)): foreach ($cards as $c): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px; font-weight: bold;"><?php echo htmlspecialchars($c['card_number']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($c['first_name'] . ' ' . $c['last_name'] . ' (' . $c['member_id'] . ')'); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($c['category_name'] ?? ''); ?></td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo ($c['status'] ?? '') === 'active' ? '#dcfce7; color: #166534;' : '#fee2e2; color: #991b1b;'; ?>">
                            <?php echo htmlspecialchars($c['status'] ?? ''); ?>
                        </span>
                    </td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($c['issued_at'] ?? ''); ?></td>
                    <td style="padding: 10px;">
                        <a href="/admin/membership/cards/<?php echo $c['id']; ?>/preview" style="color: #2563eb; margin-right: 10px;">Preview</a>
                        <a href="/admin/membership/cards/<?php echo $c['id']; ?>/download/front" target="_blank" style="color: #16a34a; margin-right: 10px;">Download</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No cards issued yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>