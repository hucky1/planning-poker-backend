<?php

declare(strict_types=1);

namespace App\Application\Auth;

use App\Application\Auth\Port\CurrentUserReaderInterface;
use App\Domain\Auth\AuthenticatedUser;

final readonly class GetCurrentUserProfile
{
    public function __construct(private CurrentUserReaderInterface $currentUserReader)
    {
    }

    public function execute(): ?AuthenticatedUser
    {
        return $this->currentUserReader->read();
    }
}
