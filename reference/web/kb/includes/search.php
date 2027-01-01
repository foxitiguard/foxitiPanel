<?php
/** Bilingual intent-aware KB search. */
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function kb_len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function kb_lower(string $s): string { return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s); }
function kb_pos(string $h, string $n) { if ($n === '') return false; return function_exists('mb_strpos') ? mb_strpos($h, $n, 0, 'UTF-8') : strpos($h, $n); }
function kb_normalize(string $s): string {
    $s = kb_lower($s);
    if (class_exists('Normalizer')) $s = Normalizer::normalize($s, Normalizer::FORM_C) ?: $s;
    $s = str_replace(['শেয়ারেড','শেয়ারেড','শেয়ার্ড'], 'shared', $s);
    $s = str_replace(['ডোমেইনের','ডোমেইনটা','ডোমেইনটি','ডোমেইন'], 'domain', $s);
    $s = str_replace(['হোস্টিংয়ের','হোস্টিংয়ের','হোস্টিংটা','হোস্টিং'], 'hosting', $s);
    $s = str_replace(['ভিপিএস'], 'vps', $s);
    $s = str_replace(['ডেডিকেটেড'], 'dedicated', $s);
    $s = str_replace(['নেমসার্ভার','ডিএনএস'], 'dns', $s);
    return trim(preg_replace('/\s+/u', ' ', $s) ?? $s);
}
function kb_detect_lang(string $query): string {
    return preg_match('/[\x{0980}-\x{09FF}]/u', $query) ? 'bn' : 'en';
}
function kb_tokens(string $query): array {
    $q = kb_normalize($query);
    $parts = preg_split('/[^\p{L}\p{N}.+-]+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $stop = ['the','a','an','is','are','what','how','can','i','we','you','please','tell','me','of','for','to','in','on','from','কত','কি','কী','হবে','হয়','হয়','এর','টা','টি','দাম','মূল্য','জানতে','চাই','আমার','একটি','একটা','দয়া','করে','বলুন'];
    return array_values(array_unique(array_filter($parts, fn($t) => kb_len($t) >= 2 && !in_array($t, $stop, true))));
}
function kb_query_intent(string $q): string {
    $q = kb_normalize($q);
    if (preg_match('/\b(price|pricing|cost|rate|দাম|মূল্য|কত টাকা|চার্জ)\b/u', $q)) return 'price';
    if (preg_match('/\b(renew|renewal|নবায়ন|রিনিউ)\b/u', $q)) return 'renewal';
    if (preg_match('/\b(transfer|ট্রান্সফার|স্থানান্তর)\b/u', $q)) return 'transfer';
    if (preg_match('/\b(dns|nameserver|a record|cname)\b/u', $q)) return 'dns';
    if (preg_match('/\b(order|buy|purchase|অর্ডার|কিনতে)\b/u', $q)) return 'order';
    if (preg_match('/\b(setup|install|configure|সেটআপ|ইনস্টল)\b/u', $q)) return 'setup';
    return 'general';
}
function kb_score_article(array $article, array $tokens, string $lang, string $query = ''): float {
    if (!$tokens) return 0.0;
    $other = $lang === 'bn' ? 'en' : 'bn';
    $title = kb_normalize((string)($article['title_' . $lang] ?? $article['title_en'] ?? ''));
    $title2 = kb_normalize((string)($article['title_' . $other] ?? ''));
    $summary = kb_normalize((string)($article['summary_' . $lang] ?? $article['summary_en'] ?? ''));
    $kw = array_map('kb_normalize', is_array($article['keywords_' . $lang] ?? null) ? $article['keywords_' . $lang] : []);
    $kw2 = array_map('kb_normalize', is_array($article['keywords_' . $other] ?? null) ? $article['keywords_' . $other] : []);
    $score = ($title !== '' && kb_pos($title, kb_normalize($query)) !== false) ? 20 : 0;
    foreach ($tokens as $t) {
        if (kb_pos($title, $t) !== false) $score += 7;
        if (kb_pos($title2, $t) !== false) $score += 3;
        if (kb_pos($summary, $t) !== false) $score += 1;
        foreach ($kw as $k) if ($k === $t || kb_pos($k, $t) !== false || kb_pos($t, $k) !== false) { $score += 7; break; }
        foreach ($kw2 as $k) if ($k === $t || kb_pos($k, $t) !== false || kb_pos($t, $k) !== false) { $score += 3; break; }
    }
    $meta = $title . ' ' . $title2 . ' ' . implode(' ', $kw) . ' ' . implode(' ', $kw2);
    $intent = kb_query_intent($query);
    if ($intent === 'price') $score += preg_match('/\b(price|pricing|cost|দাম|মূল্য|package|প্যাকেজ)\b/u', $meta) ? 15 : -8;
    if ($intent === 'dns') $score += preg_match('/\b(dns|nameserver|domain|ডোমেইন)\b/u', $meta) ? 12 : -5;
    if ($intent === 'renewal') $score += preg_match('/\b(renew|renewal|নবায়ন|রিনিউ)\b/u', $meta) ? 12 : -5;
    if ($intent === 'transfer') $score += preg_match('/\b(transfer|ট্রান্সফার)\b/u', $meta) ? 12 : -5;
    if ($intent === 'order') $score += preg_match('/\b(order|অর্ডার|purchase)\b/u', $meta) ? 10 : 0;
    if ($intent === 'setup') $score += preg_match('/\b(setup|install|সেটআপ|ইনস্টল)\b/u', $meta) ? 10 : 0;
    return max(0, (float)$score);
}
function kb_search(string $query, int $limit = 10, ?string $categoryId = null): array {
    $tokens = kb_tokens($query);
    if (!$tokens) return [];
    $lang = kb_detect_lang($query);
    $scored = [];
    foreach (kb_list_articles($categoryId) as $article) {
        $score = kb_score_article($article, $tokens, $lang, $query);
        if ($score > 0) $scored[] = ['article' => $article, 'score' => $score];
    }
    usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
    return array_slice($scored, 0, $limit);
}
