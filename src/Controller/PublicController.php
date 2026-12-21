<?php
namespace App\Controller;

use App\Entity\{Prestation, Chantier, Temoignage};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PublicController extends AbstractController
{
    #[Route('/', name: 'app_accueil', methods: ['GET'])]
    public function accueil(EntityManagerInterface $em): Response {
        return $this->render('public/accueil.html.twig', [
            'prestations' => $em->getRepository(Prestation::class)->findBy(['publie'=>true], ['ordre'=>'ASC', 'id'=>'ASC']),
            'chantiers' => $em->getRepository(Chantier::class)->findBy(['publie'=>true], ['createdAt'=>'DESC', 'id'=>'DESC'], 3),
            'temoignages' => $em->getRepository(Temoignage::class)->findBy(['publie'=>true], ['id'=>'DESC'], 2),
        ]);
    }

    #[Route('/prestations', name: 'app_prestations', methods: ['GET'])]
    public function prestations(EntityManagerInterface $em): Response {
        return $this->render('public/prestations.html.twig', ['prestations'=>$em->getRepository(Prestation::class)->findBy(['publie'=>true], ['ordre'=>'ASC', 'id'=>'ASC'])]);
    }

    #[Route('/realisations', name: 'app_chantiers', methods: ['GET'])]
    public function chantiers(EntityManagerInterface $em): Response {
        return $this->render('public/chantiers/index.html.twig', ['chantiers'=>$em->getRepository(Chantier::class)->findBy(['publie'=>true], ['createdAt'=>'DESC', 'id'=>'DESC'])]);
    }

    #[Route('/realisations/{slug}', name: 'app_chantier_show', methods: ['GET'])]
    public function chantier(string $slug, EntityManagerInterface $em): Response {
        $chantier = $em->getRepository(Chantier::class)->findOneBy(['slug'=>$slug, 'publie'=>true]);
        if (!$chantier) throw $this->createNotFoundException();
        return $this->render('public/chantiers/show.html.twig', ['chantier'=>$chantier]);
    }
}
