<?php

declare(strict_types=1);

namespace App\UI\Http\Controller\Api\Auth;

use App\Application\Auth\GetCurrentUserProfile;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class MeController extends AbstractController
{
    public function __construct(private readonly GetCurrentUserProfile $getCurrentUserProfile)
    {
    }

    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $user = $this->getCurrentUserProfile->execute();
        if ($user === null) {
            return $this->json([
                'code' => 401,
                'message' => 'Authentication required.',
            ], JsonResponse::HTTP_UNAUTHORIZED);
        }

        return $this->json([
            'id' => $user->id(),
            'email' => $user->email(),
            'roles' => $user->roles(),
        ]);
    }
}
