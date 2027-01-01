<?php
declare(strict_types=1);

namespace FoxitiPortal\Core\Module;

/**
 * Class AbstractModule
 *
 * মডিউলগুলোর জন্য বেস ক্লাস।
 */
abstract class AbstractModule implements ModuleInterface
{
    protected array $manifest;

    public function __construct(array $manifest)
    {
        $this->manifest = $manifest;
    }

    public function getName(): string
    {
        return $this->manifest['name'] ?? 'Unknown';
    }

    public function getVersion(): string
    {
        return $this->manifest['version'] ?? '1.0.0';
    }

    public function init(): void
    {
        // ডিফল্ট ইনিশিয়ালাইজেশন লজিক
    }

    public function install(): void
    {
        // ইন্সটলেশন লজিক (মাইগ্রেশন রান করা ইত্যাদি)
    }

    public function uninstall(): void
    {
        // আনইন্সটলেশন লজিক
    }
}
