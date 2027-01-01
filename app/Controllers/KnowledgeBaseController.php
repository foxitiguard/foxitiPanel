<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\KnowledgeBase;

final class KnowledgeBaseController
{
    private KnowledgeBase $kbModel;

    public function __construct()
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->kbModel = new KnowledgeBase($db);
    }

    public function index(): void
    {
        $categories = $this->kbModel->getCategories();
        View::render('client.kb_index', ['categories' => $categories]);
    }

    public function category(int $categoryId): void
    {
        $articles = $this->kbModel->getArticlesByCategory($categoryId);
        View::render('client.kb_category', ['articles' => $articles]);
    }

    public function article(int $id): void
    {
        $article = $this->kbModel->getArticle($id);
        View::render('client.kb_article', ['article' => $article]);
    }

    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        $articles = $this->kbModel->searchArticles($query);
        View::render('client.kb_search', ['articles' => $articles, 'query' => $query]);
    }
}
