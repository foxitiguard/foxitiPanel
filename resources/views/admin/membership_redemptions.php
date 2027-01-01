<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-redemptions">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Redemptions</h2>
        <a href="/admin/membership/offers" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Offers</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3 style="margin-top: 0;">Record New Redemption</h3>
        <form action="/admin/membership/redemption/record" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <input type="hidden" name="member_id" value="<?php echo htmlspecialchars($memberId ?? ''); ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><label>Member *</label>
                    <select name="member_id" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <option value="">Select member</option>
                        <?php if (!empty($members)): foreach ($members as $m): ?>
                        <option value="<?php echo htmlspecialchars($m['id']); ?>" <?php echo ($memberId == $m['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m['name'] . ' - ' . $m['member_id']); ?>
                        </option>
                        <?php endforeach; else: ?>
                        <option value="" disabled style="color: #64748b;">No members found</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div><label>Offer *</label>
                    <select name="offer_id" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <option value="">Select offer</option>
                        <?php if (!empty($offers)): foreach ($offers as $o): ?>
                        <option value="<?php echo htmlspecialchars($o['id']); ?>">
                            <?php echo htmlspecialchars($o['title'] . ' - ' . $o['discount_type'] . ': ' . number_format($o['discount_value'], 2)); ?>
                        </option>
                        <?php endforeach; else: ?>
                        <option value="" disabled style="color: #64748b;">No offers found</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><label>Notes</label><textarea name="notes" rows="2" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></textarea></div>
            </div>
            <button type="submit" style="background: #E31E24; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">Record Redemption</button>
        </form>
    </div>

    <div style="margin-top: 30px;">
        <h3 style="margin-top: 0;">Redemption History</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Member</th>
                    <th style="padding: 10px;">Offer</th>
                    <th style="padding: 10px;">Notes</th>
                    <th style="padding: 10px;">Recorded At</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($redemptions)): foreach ($redemptions as $r): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;"><?php echo htmlspecialchars($r['member_name'] . ' - ' . $r['member_id']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($r['offer_title']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars(substr($r['notes'] ?? '', 0, 50)); ?></td>
                    <td style="padding: 10px;">
                        <?php echo date('M d, Y H:i', strtotime($r['created_at'])); ?>
                    </td>
                    <td style="padding: 10px;">
                        <?php if (!empty($r['ip_address'])): ?>
                        <span title="<?php echo htmlspecialchars($r['ip_address']); ?>" style="font-size: 12px; color: #64748b;">IP: <?php echo htmlspecialchars($r['ip_address']); ?></span>
                        <?php else: ?>
                        <span style="color: #cbd5e1;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No redemptions recorded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>