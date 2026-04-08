<?php

declare(strict_types=1);

namespace App\Tests\Functional\UI\Http\Controller\Api\Auth;

use App\Infrastructure\Persistence\Doctrine\Entity\AuthUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthenticationFlowTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $this->entityManager = $entityManager;

        $this->entityManager->createQueryBuilder()->delete(AuthUser::class, 'u')->getQuery()->execute();
        $this->entityManager->clear();
    }

    public function testLoginReturnsTokenAndMeReturnsCurrentUser(): void
    {
        $password = 'secret123';
        $this->createUser('alice@example.com', $password);

        $this->client->request(
            'POST',
            '/api/auth/login',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'email' => 'alice@example.com',
                'password' => $password,
            ], JSON_THROW_ON_ERROR),
        );

        self::assertResponseIsSuccessful();

        /** @var array{token:string} $loginBody */
        $loginBody = json_decode((string) $this->client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('token', $loginBody);

        $this->client->request('GET', '/api/me', server: [
            'HTTP_AUTHORIZATION' => sprintf('Bearer %s', $loginBody['token']),
        ]);

        self::assertResponseIsSuccessful();

        /** @var array{id:int,email:string,roles:list<string>} $meBody */
        $meBody = json_decode((string) $this->client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('alice@example.com', $meBody['email']);
        self::assertContains('ROLE_USER', $meBody['roles']);
    }

    public function testMeRequiresAuthentication(): void
    {
        $this->client->request('GET', '/api/me');

        self::assertResponseStatusCodeSame(401);
    }

    private function createUser(string $email, string $plainPassword): void
    {
        $user = (new AuthUser())
            ->setEmail($email)
            ->setRoles(['ROLE_USER']);

        $user->setPassword(password_hash($plainPassword, PASSWORD_BCRYPT));

        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}
