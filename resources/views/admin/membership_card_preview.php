<?php
$csrf = \FoxitiPortal\Security\Csrf::token();
ob_start();
?>
<div class="membership-card-preview" style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Card Preview & Management for <?php echo htmlspecialchars($card['first_name'] . ' ' . $card['last_name']); ?></h2>
        <a href="/admin/membership/members" class="btn" style="background: #334155; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none;">Back to Members</a>
    </div>

    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 20px; align-items: center;">
        <div>
            <p><strong>Card Number:</strong> <?php echo htmlspecialchars($card['card_number']); ?></p>
            <p><strong>Member ID:</strong> <?php echo htmlspecialchars($card['member_id']); ?></p>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($card['category_name']); ?></p>
            <p><strong>Status:</strong> <span style="color: #166534; font-weight: bold;"><?php echo htmlspecialchars($card['status']); ?></span></p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/membership/cards/<?php echo $card['id']; ?>/download/front" target="_blank" style="background: #2563eb; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none;">Download Front PDF</a>
            <a href="/admin/membership/cards/<?php echo $card['id']; ?>/download/back" target="_blank" style="background: #2563eb; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none;">Download Back PDF</a>
            <form action="/admin/membership/cards/<?php echo $card['id']; ?>/reprint" method="POST" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                <button type="submit" style="background: #ca8a04; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">Regenerate Card</button>
            </form>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: center;">
        <div>
            <h4>Card Front Render</h4>
            <?php if (!empty($card['front_image_path'])): ?>
            <img src="/<?php echo ltrim($card['front_image_path'], '/'); ?>" alt="Card Front" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <?php else: ?>
            <p>Front preview image not generated.</p>
            <?php endif; ?>
        </div>
        <div>
            <h4>Card Back Render</h4>
            <?php if (!empty($card['back_image_path'])): ?>
            <img src="/<?php echo ltrim($card['back_image_path'], '/'); ?>" alt="Card Back" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <?php else: ?>
            <p>Back preview image not generated.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layouts/app.php';
?>
