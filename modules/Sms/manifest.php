<?php
declare(strict_types=1);

return [
    'name' => 'Sms',
    'version' => '1.0.0',
    'description' => 'Native bulk SMS engine',
    'author' => 'FoxitiPortal',
    'prefix' => 'sms',
    'dependencies' => [],
    'hooks' => ['post_login'],
    'events' => ['sms.sent', 'sms.failed'],
];
