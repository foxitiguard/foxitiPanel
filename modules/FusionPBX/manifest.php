<?php
declare(strict_types=1);

return [
    'name' => 'FusionPBX',
    'version' => '1.0.0',
    'description' => 'FusionPBX telephony integration',
    'author' => 'FoxitiPortal',
    'prefix' => 'pbx',
    'dependencies' => [],
    'hooks' => ['pre_route'],
    'events' => ['pbx.extension.created', 'pbx.call.completed'],
];
