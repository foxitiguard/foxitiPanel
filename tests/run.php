<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$argv = $_SERVER['argv'] ?? [];
$target = $argv[1] ?? __DIR__;

if (!is_dir($target)) {
    echo "Not a directory: $target" . PHP_EOL;
    exit(1);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($target, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    $base = basename($path);
    if (!str_ends_with($base, '.php') || $base === 'bootstrap.php' || $base === 'run.php') {
        continue;
    }
    runFile($path);
}

echo PHP_EOL . str_repeat('=', 60) . PHP_EOL;
echo "Results: $passed passed, $failed failed, $skipped skipped" . PHP_EOL;
exit($failed > 0 ? 1 : 0);
