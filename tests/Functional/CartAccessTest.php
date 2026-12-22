<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class CartAccessTest extends WebTestCase
{
    public function testAdminIsDenied(): void
    {
        $client = static::createClient();
        $client->loginUser($this->getUser('admin@admin.fr'));

        $client->request('GET', '/cart');
        self::assertResponseStatusCodeSame(403);

        // A missing product would be a 404 in the controller: a 403 proves the firewall denies first
        $client->request('GET', '/cart/add/999999');
        self::assertResponseStatusCodeSame(403);
    }

    public function testAnonymousIsRedirectedToLogin(): void
    {
        $client = static::createClient();

        $client->request('GET', '/cart');
        self::assertResponseRedirects('/login');
    }

    public function testClientCanSeeItsCart(): void
    {
        $client = static::createClient();
        $client->loginUser($this->getUser('client@client.fr'));

        $client->request('GET', '/cart');
        self::assertResponseIsSuccessful();
    }

    private function getUser(string $email): User
    {
        $user = static::getContainer()->get(UserRepository::class)->findOneBy(['email' => $email]);
        self::assertNotNull($user, sprintf('Missing fixture user %s', $email));

        return $user;
    }
}
