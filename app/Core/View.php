<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

final class View
{
    private static string $viewPath;

    public static function init(string $path): void
    {
        self::$viewPath = rtrim($path, DIRECTORY_SEPARATOR);
    }

    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        // Security: allow only alphanumeric characters, dots, underscores, and slashes
        // to prevent path traversal via the view name.
        if (!preg_match('#^[A-Za-z0-9_./-]+$#', $view)) {
            throw new \InvalidArgumentException("Invalid view name: $view");
        }

        $viewFile = self::$viewPath . DIRECTORY_SEPARATOR . str_replace('.', DIRECTORY_SEPARATOR, $view) . '.php';

        // Normalize and ensure the resolved path stays inside the views directory.
        $viewFile = realpath($viewFile) ?: $viewFile;
        $viewsRoot = realpath(self::$viewPath) ?: self::$viewPath;
        if (strpos($viewFile, rtrim($viewsRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR) !== 0
            && $viewFile !== $viewsRoot) {
            throw new \InvalidArgumentException("View path escapes the views directory: $view");
        }

        if (!file_exists($viewFile)) {
            throw new \Exception("View file not found: $viewFile");
        }

        // Extract into an isolated scope so caller data cannot overwrite View internals.
        extract($data, EXTR_SKIP);

        if ($layout) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            $layoutFile = self::$viewPath . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . $layout . '.php';
            if (!file_exists($layoutFile)) {
                throw new \Exception("Layout file not found: $layoutFile");
            }
            require $layoutFile;
        } else {
            require $viewFile;
        }
    }
}
