<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AuthenticationTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        // Fresh SQLite schema for every test
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $schemaTool = new SchemaTool($entityManager);
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
    }

    public function testPublicPagesAreReachable(): void
    {
        foreach (['/', '/home', '/login', '/register'] as $url) {
            $this->client->request('GET', $url);
            self::assertResponseIsSuccessful(sprintf('%s should be reachable', $url));
        }
    }

    public function testRegisterThenLogin(): void
    {
        $this->register('alice@example.com', 'secret123');
        self::assertResponseRedirects('/login');

        $user = static::getContainer()->get(EntityManagerInterface::class)
            ->getRepository(User::class)
            ->findOneBy(['email' => 'alice@example.com']);
        self::assertNotNull($user);
        self::assertNotSame('secret123', $user->getPassword(), 'The password must be hashed');

        $this->login('alice@example.com', 'secret123');
        self::assertResponseRedirects('/home');

        $this->client->followRedirect();
        self::assertSelectorTextContains('h2', 'alice@example.com');
    }

    public function testLoginWithWrongPasswordFails(): void
    {
        $this->register('bob@example.com', 'secret123');
        $this->login('bob@example.com', 'wrong-password');

        self::assertResponseRedirects('/login');
        $this->client->followRedirect();
        self::assertSelectorExists('.alert-danger');
    }

    public function testRegisterRejectsDuplicateEmail(): void
    {
        $this->register('carol@example.com', 'secret123');
        $this->register('carol@example.com', 'secret123');

        self::assertSelectorTextContains('body', 'There is already an account with this email');
        $users = static::getContainer()->get(EntityManagerInterface::class)
            ->getRepository(User::class)
            ->findBy(['email' => 'carol@example.com']);
        self::assertCount(1, $users);
    }

    public function testLoginPageRedirectsWhenAlreadyLoggedIn(): void
    {
        $this->register('dave@example.com', 'secret123');
        $this->login('dave@example.com', 'secret123');

        $this->client->request('GET', '/login');
        self::assertResponseRedirects('/home');
    }

    private function register(string $email, string $password): void
    {
        $crawler = $this->client->request('GET', '/register');
        $form = $crawler->selectButton('Register')->form([
            'registration_form[email]' => $email,
            'registration_form[plainPassword]' => $password,
        ]);
        $form['registration_form[agreeTerms]']->tick();
        $this->client->submit($form);
    }

    private function login(string $email, string $password): void
    {
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->selectButton('Sign in')->form([
            'email' => $email,
            'password' => $password,
        ]);
        $this->client->submit($form);
    }
}
