<?php
declare(strict_types=1);

return [
    'name' => 'Reseller',
    'version' => '1.0.0',
    'description' => 'Reseller management and earnings tracking',
    'author' => 'FoxitiPortal',
    'prefix' => 'reseller',
    'dependencies' => [],
    'hooks' => ['post_login', 'order.created'],
    'events' => ['reseller.order.created', 'reseller.earnings.paid'],
];
