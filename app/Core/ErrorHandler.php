<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

final class ErrorHandler
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
        set_error_handler([$this, 'handleError']);
        set_exception_handler([$this, 'handleException']);
        register_shutdown_function([$this, 'handleShutdown']);
    }

    public function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }
        $this->logger->error('PHP error', ['severity' => $severity, 'message' => $message, 'file' => $file, 'line' => $line]);
        return true;
    }

    public function handleException(\Throwable $e): void
    {
        $this->logger->error('Uncaught exception', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
        http_response_code(500);
        echo 'An unexpected error occurred. Please try again later.';
    }

    public function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            $this->logger->error('Fatal error', $error);
        }
    }
}