<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Product extends Model
{
    public function getAll(): array
    {
        return $this->db->query("SELECT p.*, c.name as category_name FROM products p JOIN product_categories c ON p.category_id = c.id")->fetchAll();
    }

    public function getByCategory(int $categoryId): array
    {
        return $this->db->query("SELECT * FROM products WHERE category_id = ?", [$categoryId])->fetchAll();
    }
}
