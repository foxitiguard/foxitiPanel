<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Models\Product;

final class ProductController
{
    private Product $productModel;

    public function __construct()
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->productModel = new Product($db);
    }

    public function index(): void
    {
        $products = $this->productModel->getAll();
        View::render('admin.products', ['products' => $products]);
    }
}
