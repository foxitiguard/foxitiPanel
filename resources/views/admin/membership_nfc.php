<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-nfc">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>NFC Device Management</h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Members</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
        <h3 style="margin-top: 0;">Register NFC Device</h3>
        <form action="/admin/membership/nfc/register" method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 10px; align-items: end;">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Member</label>
                <select name="member_id" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                    <?php if (!empty($members)): foreach ($members as $m): ?>
                    <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['first_name'] . ' ' . $m['last_name'] . ' (' . $m['member_id'] . ')'); ?></option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">NFC UID</label>
                <input type="text" name="nfc_uid" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Device Name</label>
                <input type="text" name="device_name" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <button type="submit" style="background: #E31E24; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">Register</button>
        </form>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3 style="margin-top: 0;">Registered Devices</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">UID</th>
                    <th style="padding: 10px;">Device Name</th>
                    <th style="padding: 10px;">Member</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Last Seen</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($devices)): foreach ($devices as $d): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px; font-weight: bold;"><?php echo htmlspecialchars($d['nfc_uid']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($d['device_name'] ?? ''); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')); ?></td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo ($d['is_active'] ?? 1) ? '#dcfce7; color: #166534;' : '#fee2e2; color: #991b1b;'; ?>">
                            <?php echo ($d['is_active'] ?? 1) ? 'Active' : 'Disabled'; ?>
                        </span>
                    </td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($d['last_seen_at'] ?? 'Never'); ?></td>
                    <td style="padding: 10px;">
                        <?php if (($d['is_active'] ?? 1)): ?>
                        <form action="/admin/membership/nfc/<?php echo $d['id']; ?>/disable" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <button type="submit" style="background: #dc2626; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Disable</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No NFC devices registered.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>