<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-categories">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Membership Categories</h2>
        <a href="/admin/membership/members/create" class="btn" style="background: #E31E24; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">+ Register Member</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <div style="margin-bottom: 20px;">
            <h3 style="margin-top: 0;">Add New Category</h3>
            <form action="/admin/membership/category" method="POST" style="margin-bottom: 20px;">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div><label>Category Name *</label><input name="name" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                    <div><label>Slug *</label><input name="slug" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div><label>Price ($)</label><input name="price" type="number" step="0.01" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                    <div><label>Validity (months)</label><input name="validity_months" type="number" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div><label>Color Code</label><input name="color_code" type="color" value="#dc2626" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                    <div><label>Benefits (one per line)</label><textarea name="benefits" rows="3" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;"></textarea></div>
                </div>
                <button type="submit" style="background: #E31E24; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">Create Category</button>
            </form>
        </div>

        <h3 style="margin-top: 30px;">Existing Categories</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Slug</th>
                    <th style="padding: 10px;">Price / Months</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;"><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($cat['slug']); ?></td>
                    <td style="padding: 10px;"><?php echo number_format($cat['price'], 2) . ' / ' . $cat['validity_months'] . ' mo'; ?></td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: <?php echo $cat['is_active'] ? '#dcfce7;' : '#f8fafc; ?>; color: <?php echo $cat['is_active'] ? '#166534;' : '#64748b;'; ?>">
                            <?php echo $cat['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td style="padding: 10px;">
                        <a href="/admin/membership/category/<?php echo $cat['id']; ?>/edit" style="color: #2563eb; margin-right: 5px;">Edit</a>
                        <form action="/admin/membership/category/<?php echo $cat['id']; ?>" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <button type="submit" style="background: #dc2626; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No categories defined.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
