<?php

declare(strict_types=1);

namespace App\Domain\Health;

final readonly class HealthReport
{
    public function __construct(
        private HealthStatus $status,
        private string $serviceName,
        private \DateTimeImmutable $timestamp,
    ) {
    }

    public function status(): HealthStatus
    {
        return $this->status;
    }

    public function serviceName(): string
    {
        return $this->serviceName;
    }

    public function timestamp(): \DateTimeImmutable
    {
        return $this->timestamp;
    }
}

