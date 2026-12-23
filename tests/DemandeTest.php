<?php
namespace App\Tests;

use App\Entity\DemandeDevis;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Doctrine\ORM\EntityManagerInterface;

class DemandeTest extends WebTestCase
{
    private const DONNEES = [
        'nom' => 'Jean Dupont',
        'email' => 'jean@example.com',
        'telephone' => '06 12 34 56 78',
        'ville' => 'Montpellier',
        'message' => 'Isolation de ma façade.',
        'consentementRGPD' => '1',
    ];

    private function init(): KernelBrowser
    {
        $client = static::createClient();
        $client->disableReboot();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->getConfiguration()->setUseSchemaEditorApi(true);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        return $client;
    }

    private function demandes(): array
    {
        return static::getContainer()->get(EntityManagerInterface::class)->getRepository(DemandeDevis::class)->findAll();
    }

    public function testPagesAccessibles(): void
    {
        $client = $this->init();
        $client->request('GET', '/diagnostic');
        self::assertResponseIsSuccessful();
        $client->request('GET', '/devis');
        self::assertResponseIsSuccessful();
    }

    public function testDemandeValideEstEnregistreeEtNotifiee(): void
    {
        $client = $this->init();
        $client->request('POST', '/devis', ['demande' => self::DONNEES]);

        self::assertEmailCount(1);
        self::assertResponseRedirects('/devis');
        $demandes = $this->demandes();
        self::assertCount(1, $demandes);
        self::assertSame('devis', $demandes[0]->getType());
        self::assertSame('nouveau', $demandes[0]->getStatut());
    }

    public function testRobotNonEnregistre(): void
    {
        $client = $this->init();
        $client->request('POST', '/devis', ['demande' => self::DONNEES + ['siteWeb' => 'http://spam.example']]);

        self::assertResponseRedirects('/devis');
        self::assertEmailCount(0);
        self::assertCount(0, $this->demandes());
    }

    public function testConsentementObligatoire(): void
    {
        $client = $this->init();
        $donnees = self::DONNEES;
        unset($donnees['consentementRGPD']);
        $client->request('POST', '/diagnostic', ['demande' => $donnees]);

        self::assertResponseStatusCodeSame(422);
        self::assertCount(0, $this->demandes());
    }
}