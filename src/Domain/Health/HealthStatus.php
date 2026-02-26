<?php

declare(strict_types=1);

namespace App\Domain\Health;

enum HealthStatus: string
{
    case OK = 'ok';
}

