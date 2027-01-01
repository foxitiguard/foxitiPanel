<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-offers">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Offers & Partners</h2>
        <a href="/admin/membership/categories" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Categories</a>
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

        <h3 style="margin-top: 30px;">Add New Offer</h3>
        <form action="/admin/membership/offer" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                <div><label>Partner</label><select name="partner_id" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"><option value="">Select partner</option><?php foreach ($partners as $p): ?><option value="<?php echo htmlspecialchars($p['id']); ?>"><?php echo htmlspecialchars($p['name']); ?></option><?php endforeach; ?></select></div>
                <div><label>Title *</label><input name="title" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Discount Type</label><select name="discount_type" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"><option value="percent">Percent</option><option value="amount">Amount</option></select></div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                <div><label>Discount Value</label><input name="discount_value" step="0.01" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Min Spend</label><input name="min_spend" step="0.01" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Max Discount</label><input name="max_discount" step="0.01" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><label>Valid From</label><input name="valid_from" type="date" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                <div><label>Valid To</label><input name="valid_to" type="date" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
            </div>
            <div><label>Terms / Conditions</label><textarea name="terms" rows="3" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></textarea></div>
            <button type="submit" style="background: #E31E24; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">Create Offer</button>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
