<?php
namespace App\Tests;

use App\Entity\{Chantier, ChantierImage, Prestation, DemandeDevis, PieceJointe};
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class FoundationTest extends WebTestCase
{
    public function testPersistencePublicRoutesAndHistoricalDisclosure(): void {
        $client = static::createClient();
        $client->disableReboot();
        $em = static::getContainer()->get('doctrine')->getManager();
        $metadata = $em->getMetadataFactory()->getAllMetadata();
        self::assertCount(7, $metadata);
        self::assertSame([], (new \Doctrine\ORM\Tools\SchemaValidator($em))->validateMapping());
        $em->getConfiguration()->setUseSchemaEditorApi(true);
        (new SchemaTool($em))->createSchema($metadata);

        $prestation = (new Prestation())->setSlug('ite')->setTitre('ITE')->setPublie(true);
        $chantier = (new Chantier())->setSlug('immeuble-2025')->setTitre('Immeuble collectif')->setAnnee(2025)->setVille('Montpellier')->setAvantCreation(true)->setPublie(true)->addPrestation($prestation);
        $photo = (new ChantierImage())->setNomStocke('ab12.webp')->setAlt('Fa�ade');
        $chantier->addImage($photo)->setCouverture($photo);
        $hidden = (new Chantier())->setSlug('brouillon')->setTitre('Brouillon');
        $demande = (new DemandeDevis())->setNom('Test')->setEmail('test@example.com')->setTelephone('0600000000')->setVille('Montpellier')->setConsentementRGPD(true);
        $piece = (new PieceJointe())->setNomOriginal('test.pdf')->setNomStocke('test.pdf')->setMime('application/pdf')->setTaille(100);
        $demande->addPieceJointe($piece);
        foreach ([$prestation, $chantier, $hidden, $demande] as $entity) $em->persist($entity);
        $em->flush();
        self::assertSame($demande, $piece->getDemande());
        $demande->removePieceJointe($piece);
        $em->flush();
        self::assertSame(0, $em->getRepository(PieceJointe::class)->count([]));
        $id = $chantier->getId();
        $em->clear();
        $reloaded = $em->find(Chantier::class, $id);
        self::assertSame($reloaded, $reloaded->getCouverture()->getChantier());
        self::assertCount(1, $reloaded->getPrestations());
        $reloaded->removeImage($reloaded->getCouverture());
        $em->flush();
        self::assertSame(0, $em->getRepository(ChantierImage::class)->count([]));

        foreach (['/', '/prestations', '/realisations', '/realisations/immeuble-2025'] as $url) {
            $client->request('GET', $url);
            self::assertResponseIsSuccessful();
        }
        self::assertStringContainsString('avant la création', $client->getResponse()->getContent());
        $client->request('GET', '/realisations/brouillon');
        self::assertResponseStatusCodeSame(404);
        $client->request('GET', '/realisations/inconnu');
        self::assertResponseStatusCodeSame(404);
    }

    public function testCoverPairingAndValidation(): void {
        self::bootKernel();
        $validator = static::getContainer()->get('validator');
        $c = new Chantier();
        $image = (new ChantierImage())->setNomStocke('a1.webp')->setAlt('Façade avant travaux')->setType('avant')->setGroupe('est');
        $c->addImage($image)->setCouverture($image);
        self::assertSame('/uploads/chantiers/a1.webp', $image->getUrl());
        self::assertNull($c->getPairesAvantApres()[0]['apres']);
        self::assertCount(0, $validator->validate($image));
        $image->setGroupe(null);
        self::assertGreaterThan(0, count($validator->validate($image)));
        $image->setGroupe('est');
        $c->removeImage($image);
        self::assertNull($c->getCouverture());
        self::assertNull($image->getChantier());
        $this->expectException(\InvalidArgumentException::class);
        (new Chantier())->setCouverture($image);
    }
}
