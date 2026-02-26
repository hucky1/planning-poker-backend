<?php

declare(strict_types=1);

namespace App\Application\Health\Port;

interface ServiceNameResolverInterface
{
    public function resolve(): string;
}

