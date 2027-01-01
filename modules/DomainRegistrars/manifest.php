<?php
declare(strict_types=1);

return [
    'name' => 'DomainRegistrars',
    'version' => '1.0.0',
    'description' => 'Domain registrar integrations',
    'author' => 'FoxitiPortal',
    'prefix' => 'domains',
    'dependencies' => [],
    'hooks' => ['order.created'],
    'events' => ['domain.registered', 'domain.renewed'],
];
