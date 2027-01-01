<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-member-edit" style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Edit Member: <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none;">Back</a>
    </div>

    <form action="/admin/membership/members/<?php echo (int)$member['id']; ?>/update" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">First Name *</label>
                <input type="text" name="first_name" required value="<?php echo htmlspecialchars($member['first_name']); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Last Name *</label>
                <input type="text" name="last_name" required value="<?php echo htmlspecialchars($member['last_name']); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($member['email'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($member['phone'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Membership Category</label>
                <select name="category_id" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                    <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ((int)$cat['id'] === (int)$member['category_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?> (<?php echo $cat['validity_months']; ?> mos)
                    </option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Status</label>
                <select name="status" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                    <?php foreach (['active','expired','suspended','cancelled'] as $st): ?>
                    <option value="<?php echo $st; ?>" <?php echo ($member['status'] === $st) ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Gender</label>
                <select name="gender" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                    <?php foreach (['male','female','other'] as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo (($member['gender'] ?? '') === $g) ? 'selected' : ''; ?>><?php echo ucfirst($g); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Date of Birth</label>
                <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($member['date_of_birth'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Joined At</label>
                <input type="date" name="joined_at" value="<?php echo htmlspecialchars(substr($member['joined_at'] ?? '', 0, 10)); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Address</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($member['address'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Expires At</label>
                <input type="date" name="expires_at" value="<?php echo htmlspecialchars(substr($member['expires_at'] ?? '', 0, 10)); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">City</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($member['city'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Postal Code</label>
                <input type="text" name="postal_code" value="<?php echo htmlspecialchars($member['postal_code'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Country</label>
                <input type="text" name="country" value="<?php echo htmlspecialchars($member['country'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Replace Photo (optional)</label>
            <input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            <?php if (!empty($member['photo_path'])): ?>
            <p style="margin-top: 8px; font-size: 13px; color: #475569;">Current photo: <?php echo htmlspecialchars($member['photo_path']); ?></p>
            <?php endif; ?>
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="margin-bottom: 10px;">Digital Card</h4>
            <?php if ($card): ?>
            <p style="font-size: 13px; color: #475569;">Card Number: <strong><?php echo htmlspecialchars($card['card_number']); ?></strong> &nbsp; Status: <?php echo htmlspecialchars($card['status']); ?></p>
            <a href="/admin/membership/cards/<?php echo $card['id']; ?>/preview" style="color: #2563eb;">Preview / Reprint Card</a>
            <?php else: ?>
            <p style="font-size: 13px; color: #64748b;">No card issued yet.</p>
            <?php endif; ?>
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="margin-bottom: 10px;">NFC Devices</h4>
            <?php if (!empty($nfcDevices)): foreach ($nfcDevices as $d): ?>
            <p style="font-size: 13px; color: #475569; margin: 4px 0;"><?php echo htmlspecialchars($d['nfc_uid']); ?> — <?php echo htmlspecialchars($d['device_name'] ?? ''); ?> (<?php echo ($d['is_active'] ?? 1) ? 'Active' : 'Disabled'; ?>)</p>
            <?php endforeach; else: ?>
            <p style="font-size: 13px; color: #64748b;">No NFC devices registered.</p>
            <?php endif; ?>
        </div>

        <button type="submit" style="background: #E31E24; color: white; border: none; padding: 12px 20px; font-size: 16px; font-weight: bold; border-radius: 5px; cursor: pointer;">Update Member</button>
    </form>

    <form action="/admin/membership/members/<?php echo (int)$member['id']; ?>/delete" method="POST" style="margin-top: 20px; text-align: right;">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
        <button type="submit" onclick="return confirm('Soft-delete this member?');" style="background: #dc2626; color: white; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer;">Delete Member</button>
    </form>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>