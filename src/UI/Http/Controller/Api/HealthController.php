<?php

declare(strict_types=1);

namespace App\UI\Http\Controller\Api;

use App\Application\Health\GetHealthReport;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class HealthController extends AbstractController
{
    public function __construct(private readonly GetHealthReport $getHealthReport)
    {
    }

    #[Route('/api/health', name: 'api_health', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $report = $this->getHealthReport->execute();

        return $this->json([
            'status' => $report->status()->value,
            'service' => $report->serviceName(),
            'timestamp' => $report->timestamp()->format(\DateTimeInterface::ATOM),
        ]);
    }
}

