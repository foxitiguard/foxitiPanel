<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

class Model
{
    protected Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
}
