<?php

declare(strict_types=1);

namespace App\Infrastructure\Common;

use App\Application\Common\ClockInterface;

final class SystemClock implements ClockInterface
{
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }
}

