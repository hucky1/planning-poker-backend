<?php

declare(strict_types=1);

namespace App\Application\Auth\Port;

use App\Domain\Auth\AuthenticatedUser;

interface CurrentUserReaderInterface
{
    public function read(): ?AuthenticatedUser;
}
