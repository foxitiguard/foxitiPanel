<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class KnowledgeBase extends Model
{
    public function getCategories(): array
    {
        return $this->db->query("SELECT * FROM kb_categories ORDER BY name ASC")->fetchAll();
    }

    public function getArticlesByCategory(int $categoryId): array
    {
        return $this->db->query(
            "SELECT * FROM kb_articles WHERE category_id = ? AND is_published = 1 ORDER BY title ASC",
            [$categoryId]
        )->fetchAll();
    }

    public function getArticle(int $id): ?array
    {
        $stmt = $this->db->query("SELECT * FROM kb_articles WHERE id = ? AND is_published = 1", [$id]);
        $article = $stmt->fetch();
        if ($article) {
            $this->db->query("UPDATE kb_articles SET views = views + 1 WHERE id = ?", [$id]);
        }
        return $article ?: null;
    }

    public function searchArticles(string $query): array
    {
        return $this->db->query(
            "SELECT * FROM kb_articles WHERE (title LIKE ? OR content LIKE ?) AND is_published = 1",
            ["%$query%", "%$query%"]
        )->fetchAll();
    }

    public function createCategory(string $name, ?string $description = null, string $icon = 'fa-book'): int
    {
        $this->db->query(
            "INSERT INTO kb_categories (name, description, icon) VALUES (?, ?, ?)",
            [$name, $description, $icon]
        );
        return (int)$this->db->lastInsertId();
    }

    public function createArticle(int $categoryId, string $title, string $content): int
    {
        $this->db->query(
            "INSERT INTO kb_articles (category_id, title, content) VALUES (?, ?, ?)",
            [$categoryId, $title, $content]
        );
        return (int)$this->db->lastInsertId();
    }
}
