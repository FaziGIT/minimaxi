<?php

namespace App\Tests\Functional;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class WishlistAccessTest extends WebTestCase
{
    public function testAdminIsDenied(): void
    {
        $client = static::createClient();
        $client->loginUser($this->getUser('admin@admin.fr'));

        $client->request('GET', '/wishlist');
        self::assertResponseStatusCodeSame(403);

        // A missing product would be a 404 in the controller: a 403 proves the firewall denies first
        $client->request('GET', '/wishlist/add/999999');
        self::assertResponseStatusCodeSame(403);
    }

    public function testAnonymousIsRedirectedToLogin(): void
    {
        $client = static::createClient();

        $client->request('GET', '/wishlist');
        self::assertResponseRedirects('/login');
    }

    public function testClientCanSeeItsWishlist(): void
    {
        $client = static::createClient();
        $client->loginUser($this->getUser('client@client.fr'));

        $client->request('GET', '/wishlist');
        self::assertResponseIsSuccessful();
    }

    private function getUser(string $email): \App\Entity\User
    {
        $user = static::getContainer()->get(UserRepository::class)->findOneBy(['email' => $email]);
        self::assertNotNull($user, sprintf('Missing fixture user %s', $email));

        return $user;
    }
}
