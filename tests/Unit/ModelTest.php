<?php
declare(strict_types=1);

/**
 * Unit tests for FoxitiPortal\Core\Model and concrete models.
 */

use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\Product;

$config = require __DIR__ . '/../../config/database.php';
$db = new Database($config);

// ---- Product model ----
$product = new Product($db);
$products = $product->getAll();
assertTrue(is_array($products), 'Product::getAll() returns an array');
if ($products) {
    assertTrue(isset($products[0]['name']) || isset($products[0]['id']),
        'Product::getAll() rows contain product fields');
}

// ---- Model base constructs with a Database ----
$model = new Product($db);
assertTrue($model instanceof Product, 'Model subclass instantiates');

echo PHP_EOL;
