<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-dashboard">
    <h2>FoxitiMember Dashboard</h2>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <div style="background: #111318; color: white; padding: 20px; border-radius: 8px;">
            <h3>Total Members</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 5px 0 0;"><?php echo $stats['total_members'] ?? 0; ?></p>
        </div>
        <div style="background: #16a34a; color: white; padding: 20px; border-radius: 8px;">
            <h3>Active Members</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 5px 0 0;"><?php echo $stats['active_members'] ?? 0; ?></p>
        </div>
        <div style="background: #ca8a04; color: white; padding: 20px; border-radius: 8px;">
            <h3>Expired / Suspended</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 5px 0 0;"><?php echo ($stats['expired_members'] ?? 0) + ($stats['suspended_members'] ?? 0); ?></p>
        </div>
        <div style="background: #dc2626; color: white; padding: 20px; border-radius: 8px;">
            <h3>Cards Issued</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 5px 0 0;"><?php echo $stats['total_cards'] ?? 0; ?></p>
        </div>
    </div>

    <div style="display: flex; gap: 10px; margin-bottom: 25px;">
        <a href="/admin/membership/members/create" class="btn" style="background: #E31E24; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">+ Register New Member</a>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">View All Members</a>
        <a href="/admin/membership/cards" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Manage Cards</a>
        <a href="/admin/membership/import" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Bulk Import CSV</a>
        <a href="/admin/membership/nfc" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">NFC Devices</a>
        <a href="/admin/membership/offers" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Offers & Partners</a>
        <a href="/admin/membership/verification-logs" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Verification Logs</a>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <h3>Recent Members</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                        <th style="padding: 8px;">ID</th>
                        <th style="padding: 8px;">Name</th>
                        <th style="padding: 8px;">Status</th>
                        <th style="padding: 8px;">Expires</th>
                        <th style="padding: 8px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentMembers)): foreach ($recentMembers as $m): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 8px; font-weight: bold;"><?php echo htmlspecialchars($m['member_id']); ?></td>
                        <td style="padding: 8px;"><?php echo htmlspecialchars($m['first_name'] . ' ' . $m['last_name']); ?></td>
                        <td style="padding: 8px;">
                            <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo $m['status'] === 'active' ? '#dcfce7; color: #166534;' : '#fee2e2; color: #991b1b;'; ?>">
                                <?php echo htmlspecialchars($m['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 8px;"><?php echo htmlspecialchars($m['expires_at']); ?></td>
                        <td style="padding: 8px;">
                            <a href="/admin/membership/members/<?php echo $m['id']; ?>/edit" style="color: #2563eb;">Edit / Card</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" style="padding: 15px; text-align: center; color: #64748b;">No members registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <h3>Verification Status Summary</h3>
            <ul style="list-style: none; padding: 0; margin-top: 15px;">
                <?php foreach ($verificationCounts as $vc): ?>
                <li style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                    <span style="text-transform: capitalize;"><?php echo htmlspecialchars($vc['status']); ?></span>
                    <strong style="background: #f8fafc; padding: 2px 8px; border-radius: 4px;"><?php echo $vc['total']; ?></strong>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
