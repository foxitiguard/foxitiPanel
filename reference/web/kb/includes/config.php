<?php
/**
 * Foxitiguard Knowledge Base — config (v1)
 * Lightweight, file-based. No MySQL.
 */
declare(strict_types=1);

$kb = [
    'name'       => 'Foxitiguard Knowledge Base',
    'name_bn'    => 'Foxitiguard নলেজ বেস',
    'version'    => '1.0',
    'base_path'  => dirname(__DIR__),
    'data_path'  => dirname(__DIR__) . '/data',
    'articles_path' => dirname(__DIR__) . '/data/articles',
    'tickets_path'  => dirname(__DIR__) . '/tickets',
    'portal'     => 'https://portal.foxitiguard.com',
    'website'    => 'https://www.foxitiguard.com',
    'support_email' => 'support@foxitiguard.com',
    'default_lang'  => 'bn',          // bn | en
    'per_page'      => 10,
];

function kb_path(string $key): string {
    global $kb;
    return $kb[$key] ?? '';
}

function kb_load_categories(): array {
    $file = kb_path('data_path') . '/categories.json';
    if (!is_readable($file)) return [];
    $data = json_decode((string)file_get_contents($file), true);
    return is_array($data['categories'] ?? null) ? $data['categories'] : [];
}

function kb_load_article(string $id): ?array {
    $id = preg_replace('/[^a-z0-9\-]/', '', strtolower($id));
    $file = kb_path('articles_path') . '/' . $id . '.json';
    if (!is_readable($file)) return null;
    $data = json_decode((string)file_get_contents($file), true);
    return is_array($data) ? $data : null;
}

function kb_list_articles(?string $categoryId = null): array {
    $dir = kb_path('articles_path');
    $files = glob($dir . '/*.json') ?: [];
    $list = [];
    foreach ($files as $f) {
        $data = json_decode((string)file_get_contents($f), true);
        if (!is_array($data) || ($data['status'] ?? '') !== 'published') continue;
        if ($categoryId !== null && ($data['category_id'] ?? '') !== $categoryId) continue;
        $list[] = $data;
    }
    usort($list, fn($a, $b) => strcmp($a['id'] ?? '', $b['id'] ?? ''));
    return $list;
}

function kb_e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
