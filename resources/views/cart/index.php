<?php
$content = "<h1>Shopping Cart</h1><p>Review and checkout your selected products.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Shopping Cart</h2>

        <?php $items = $cart->getItems(); ?>
        <?php if (!empty($items)): ?>
            <table class="w-full text-left border-collapse mb-6">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3">Product</th>
                        <th class="p-3">Domain</th>
                        <th class="p-3 text-right">Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr class="border-b">
                            <td class="p-3"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($item['domain'] ?? '-') ?></td>
                            <td class="p-3 text-right">$<?= number_format($item['amount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="space-y-4">
                <form action="/cart/apply-coupon" method="POST" class="flex gap-2">
                    <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                    <input type="text" name="coupon_code" placeholder="Enter coupon code" class="border rounded px-3 py-2 flex-grow" required>
                    <button type="submit" class="btn btn-secondary">Apply Coupon</button>
                </form>

                <?php if (isset($_SESSION['applied_coupon'])): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                        Coupon "<?= htmlspecialchars($_SESSION['applied_coupon']['code']) ?>" applied!
                    </div>
                <?php endif; ?>

                <div class="flex justify-between items-center pt-4 border-t">
                    <span class="text-lg font-bold">Total: $<?= number_format($cart->calculateTotal(), 2) ?></span>
                    <form action="/cart/checkout" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                        <button type="submit" class="btn btn-primary">Checkout</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <p class="text-gray-500">Your cart is currently empty.</p>
            <a href="/admin/products" class="btn btn-primary mt-4">Add Products</a>
        <?php endif; ?>
    </div>
</div>
