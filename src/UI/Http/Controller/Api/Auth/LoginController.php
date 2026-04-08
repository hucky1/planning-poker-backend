<?php

declare(strict_types=1);

namespace App\UI\Http\Controller\Api\Auth;

use LogicException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LoginController extends AbstractController
{
    #[Route('/api/auth/login', name: 'api_auth_login', methods: ['POST'])]
    public function __invoke(): Response
    {
        throw new LogicException('This endpoint is handled by the Symfony security firewall.');
    }
}
