<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-members">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Membership Directory</h2>
        <a href="/admin/membership/members/create" class="btn" style="background: #E31E24; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">+ Register Member</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Member ID</th>
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Email / Phone</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Expires</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($members)): foreach ($members as $m): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px; font-weight: bold;"><?php echo htmlspecialchars($m['member_id']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($m['first_name'] . ' ' . $m['last_name']); ?></td>
                    <td style="padding: 10px; font-size: 13px; color: #475569;">
                        <?php echo htmlspecialchars($m['email']); ?><br>
                        <?php echo htmlspecialchars($m['phone']); ?>
                    </td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo $m['status'] === 'active' ? '#dcfce7; color: #166534;' : '#fee2e2; color: #991b1b;'; ?>">
                            <?php echo htmlspecialchars($m['status']); ?>
                        </span>
                    </td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($m['expires_at']); ?></td>
                    <td style="padding: 10px;">
                        <a href="/admin/membership/members/<?php echo $m['id']; ?>/edit" style="color: #2563eb; margin-right: 10px;">Edit</a>
                        <form action="/admin/membership/members/<?php echo $m['id']; ?>/renew" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <button type="submit" style="background: none; border: none; color: #16a34a; cursor: pointer; padding: 0;">Renew</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No members found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
