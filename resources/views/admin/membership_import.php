<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-import">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Bulk CSV/Excel Import</h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Back to Members</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3 style="margin-top: 0;">Import Members from CSV</h3>
        <p style="color: #475569; margin-bottom: 20px;">CSV must include columns: first_name, last_name, email, phone (required). Other columns optional: member_id, gender, date_of_birth, address, city, postal_code, country.</p>

        <form action="/admin/membership/import/process" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">CSV File</label>
                <input type="file" name="csv_file" accept=".csv,.xlsx" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 10px; color: #64748b;">
                <small>Expected: ~200 rows per upload. ZIP export with error logs will be generated automatically.</small>
            </div>
            <button type="submit" style="background: #E31E24; color: white; border: none; padding: 12px 20px; font-size: 14px; border-radius: 4px; cursor: pointer;">Import Members</button>
        </form>

        <h3 style="margin-top: 30px;">Recent Import Jobs</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px;">Filename</th>
                    <th style="padding: 10px;">Rows</th>
                    <th style="padding: 10px;">Imported</th>
                    <th style="padding: 10px;">Failed</th>
                    <th style="padding: 10px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($jobs)): foreach ($jobs as $j): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;"><?php echo htmlspecialchars($j['filename']); ?></td>
                    <td style="padding: 10px;"><?php echo $j['total_rows']; ?></td>
                    <td style="padding: 10px;"><?php echo $j['imported']; ?></td>
                    <td style="padding: 10px;"><?php echo $j['failed']; ?></td>
                    <td style="padding: 10px;">
                        <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; background: #f8fafc; color: #64748b;">
                            <?php echo ucfirst($j['status'] ?? 'pending'); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No import jobs recorded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
