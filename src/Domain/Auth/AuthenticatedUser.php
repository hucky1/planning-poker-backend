<?php

declare(strict_types=1);

namespace App\Domain\Auth;

final readonly class AuthenticatedUser
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        private int $id,
        private string $email,
        private array $roles,
    ) {
    }

    public function id(): int
    {
        return $this->id;
    }

    public function email(): string
    {
        return $this->email;
    }

    /**
     * @return list<string>
     */
    public function roles(): array
    {
        return $this->roles;
    }
}
