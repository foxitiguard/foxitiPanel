<?php
/**
 * Minimal bilingual article view for Knowledge Base.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

$id = preg_replace('/[^a-z0-9\-]/', '', strtolower((string)($_GET['id'] ?? '')));
$article = $id ? kb_load_article($id) : null;
$lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'bn';

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Article not found';
    // Fall back to plain message if main header not available
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Not found</title></head><body style="font-family:sans-serif;padding:40px"><h1>Article not found</h1><p><a href="../support.php">Back to Support</a></p></body></html>';
    exit;
}

$title = $article['title_' . $lang] ?? $article['title_en'];
$summary = $article['summary_' . $lang] ?? $article['summary_en'];
$content = $article['content_' . $lang] ?? $article['content_en'];
$tips = $article['troubleshooting'][$lang] ?? $article['troubleshooting']['en'] ?? [];

// Simple markdown-ish: ## headings and newlines
function kb_render_content(string $text): string {
    $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
    $text = preg_replace('/\n{2,}/', '</p><p>', trim($text));
    return '<p>' . $text . '</p>';
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> — Foxitiguard Knowledge Base</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--red:#e32636;--black:#111;--gray:#656b73;--border:#ececef;--light:#f7f7f8}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Inter,system-ui,sans-serif;color:var(--black);line-height:1.7;background:#fff}
html[lang=bn] body{font-family:'Hind Siliguri',Inter,sans-serif}
.wrap{max-width:760px;margin:0 auto;padding:28px 20px 60px}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:28px;flex-wrap:wrap}
.top a{color:var(--red);font-weight:700;text-decoration:none;font-size:14px}
.lang a{display:inline-block;padding:6px 12px;border-radius:6px;border:1px solid var(--border);margin-left:6px;color:var(--gray);font-weight:700;font-size:13px}
.lang a.active{background:var(--red);color:#fff;border-color:var(--red)}
h1{font-size:clamp(24px,4vw,32px);letter-spacing:-.5px;margin-bottom:10px;line-height:1.25}
.summary{color:var(--gray);font-size:16px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid var(--border)}
.article-body h2{font-size:18px;margin:26px 0 8px;color:var(--black)}
.article-body p{margin-bottom:12px;color:#333}
.tips{margin-top:36px;background:var(--light);border-radius:12px;padding:20px 22px;border-left:4px solid var(--red)}
.tips h3{font-size:15px;margin-bottom:10px}
.tips li{margin:6px 0 6px 18px;font-size:14px;color:#444}
.related{margin-top:28px}
.related a{display:inline-block;margin:4px 8px 4px 0;padding:8px 14px;border:1px solid var(--border);border-radius:8px;text-decoration:none;color:var(--black);font-size:13px;font-weight:600}
.related a:hover{border-color:var(--red);color:var(--red)}
</style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <a href="../support.php">← Support</a>
    <div class="lang">
      <a href="?id=<?= urlencode($id) ?>&lang=bn" class="<?= $lang==='bn'?'active':'' ?>">বাংলা</a>
      <a href="?id=<?= urlencode($id) ?>&lang=en" class="<?= $lang==='en'?'active':'' ?>">English</a>
    </div>
  </div>
  <h1><?= htmlspecialchars($title) ?></h1>
  <p class="summary"><?= htmlspecialchars($summary) ?></p>
  <div class="article-body"><?= kb_render_content($content) ?></div>
  <?php if ($tips): ?>
  <div class="tips">
    <h3><?= $lang==='bn' ? 'সমস্যা সমাধান' : 'Troubleshooting' ?></h3>
    <ul><?php foreach ($tips as $t): ?><li><?= htmlspecialchars($t) ?></li><?php endforeach; ?></ul>
  </div>
  <?php endif; ?>
  <?php if (!empty($article['related'])): ?>
  <div class="related">
    <strong><?= $lang==='bn' ? 'সম্পর্কিত' : 'Related' ?>:</strong><br>
    <?php foreach ($article['related'] as $rid):
      $rel = kb_load_article($rid);
      if (!$rel) continue;
    ?>
    <a href="?id=<?= urlencode($rid) ?>&lang=<?= $lang ?>"><?= htmlspecialchars($rel['title_'.$lang] ?? $rel['title_en']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
