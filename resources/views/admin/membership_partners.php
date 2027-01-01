<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-partners">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Partners</h2>
        <a href="/admin/membership/offers" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Offers</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3 style="margin-top: 0;">Add New Partner</h3>
        <form action="/admin/membership/partner" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><label>Partner Name *</label><input name="name" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Website</label><input name="website" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><label>Contact Email</label><input name="contact_email" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Contact Phone</label><input name="contact_phone" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
            </div>
            <div><label>Address</label><textarea name="address" rows="2" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></textarea></div>
            <button type="submit" style="background: #E31E24; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">Add Partner</button>
        </form>

        <h3 style="margin-top: 30px;">Existing Partners</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Website</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($partners)): foreach ($partners as $p): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;"><?php echo htmlspecialchars($p['name']); ?></td>
                    <td style="padding: 10px;"><a href="<?php echo htmlspecialchars($p['website']); ?>" target="_blank"><?php echo htmlspecialchars(substr($p['website'], 0, 30)); ?>...</a></td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: #dcfce7; color: #166534;">Active</span>
                    </td>
                    <td style="padding: 10px;">
                        <a href="/admin/membership/partner/<?php echo $p['id']; ?>/edit" style="color: #2563eb; margin-right: 5px;">Edit</a>
                        <form action="/admin/membership/partner/<?php echo $p['id']; ?>" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <button type="submit" style="background: #dc2626; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="4" style="padding: 20px; text-align: center; color: #64748b;">No partners registered.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
