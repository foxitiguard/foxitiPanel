<?php
declare(strict_types=1);

namespace FoxitiPortal\Core\Module;

/**
 * Interface ModuleInterface
 *
 * সকল মডিউলের জন্য এই ইন্টারফেসটি বাধ্যতামূলক।
 */
interface ModuleInterface
{
    public function getName(): string;
    public function getVersion(): string;
    public function init(): void;
    public function install(): void;
    public function uninstall(): void;
}
