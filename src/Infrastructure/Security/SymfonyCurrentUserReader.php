<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\Auth\Port\CurrentUserReaderInterface;
use App\Domain\Auth\AuthenticatedUser;
use App\Infrastructure\Persistence\Doctrine\Entity\AuthUser;
use Symfony\Bundle\SecurityBundle\Security;

final readonly class SymfonyCurrentUserReader implements CurrentUserReaderInterface
{
    public function __construct(private Security $security)
    {
    }

    public function read(): ?AuthenticatedUser
    {
        $user = $this->security->getUser();
        if (!$user instanceof AuthUser || $user->getId() === null) {
            return null;
        }

        return new AuthenticatedUser(
            $user->getId(),
            $user->getEmail(),
            $user->getRoles(),
        );
    }
}
