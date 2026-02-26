<?php

declare(strict_types=1);

namespace App\Infrastructure\Health;

use App\Application\Health\Port\ServiceNameResolverInterface;

final readonly class ConfigServiceNameResolver implements ServiceNameResolverInterface
{
    public function __construct(private string $serviceName)
    {
    }

    public function resolve(): string
    {
        return $this->serviceName;
    }
}

