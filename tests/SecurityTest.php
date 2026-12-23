<?php
namespace App\Tests;

use App\Entity\User;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityTest extends WebTestCase
{
    public function testAdminIsProtected(): void
    {
        $client = static::createClient();
        $client->disableReboot();
        $em = static::getContainer()->get('doctrine')->getManager();
        if (!$em instanceof \Doctrine\ORM\EntityManagerInterface) {
            self::fail('Expected EntityManagerInterface');
        }
        $em->getConfiguration()->setSchemaAssetsFilter(static fn (): bool => true);

        $em->getConfiguration()->setUseSchemaEditorApi(true);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        $client->request('GET', '/admin');
        self::assertResponseRedirects('/connexion');

        $client->request('GET', '/connexion');
        self::assertResponseIsSuccessful();
        
        $client->request('GET', '/deconnexion');
        self::assertResponseRedirects('/');
        $client->request('GET', '/admin');
        self::assertResponseRedirects('/connexion');

        $admin = (new User())->setEmail('admin@example.com')->setRoles(['ROLE_ADMIN'])->setPassword('hash-de-test');
        $em->persist($admin);
        $em->flush();

        $client->loginUser($admin);
        $client->request('GET', '/admin');
        self::assertResponseIsSuccessful();

        
    }
}