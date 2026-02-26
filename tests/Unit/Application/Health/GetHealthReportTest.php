<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Health;

use App\Application\Common\ClockInterface;
use App\Application\Health\GetHealthReport;
use App\Application\Health\Port\ServiceNameResolverInterface;
use App\Domain\Health\HealthStatus;
use PHPUnit\Framework\TestCase;

final class GetHealthReportTest extends TestCase
{
    public function testItBuildsAHealthReportFromPorts(): void
    {
        $fixedTime = new \DateTimeImmutable('2026-02-26T00:00:00+00:00');

        $useCase = new GetHealthReport(
            new class ($fixedTime) implements ClockInterface {
                public function __construct(private readonly \DateTimeImmutable $fixedTime)
                {
                }

                public function now(): \DateTimeImmutable
                {
                    return $this->fixedTime;
                }
            },
            new class () implements ServiceNameResolverInterface {
                public function resolve(): string
                {
                    return 'planning-poker-backend';
                }
            },
        );

        $report = $useCase->execute();

        self::assertSame(HealthStatus::OK, $report->status());
        self::assertSame('planning-poker-backend', $report->serviceName());
        self::assertSame('2026-02-26T00:00:00+00:00', $report->timestamp()->format(\DateTimeInterface::ATOM));
    }
}
