<?php

declare(strict_types=1);

namespace App\Application\Health;

use App\Application\Common\ClockInterface;
use App\Application\Health\Port\ServiceNameResolverInterface;
use App\Domain\Health\HealthReport;
use App\Domain\Health\HealthStatus;

final readonly class GetHealthReport
{
    public function __construct(
        private ClockInterface $clock,
        private ServiceNameResolverInterface $serviceNameResolver,
    ) {
    }

    public function execute(): HealthReport
    {
        return new HealthReport(
            HealthStatus::OK,
            $this->serviceNameResolver->resolve(),
            $this->clock->now(),
        );
    }
}

