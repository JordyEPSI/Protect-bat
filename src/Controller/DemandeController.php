<?php
namespace App\Controller;

use App\Entity\DemandeDevis;
use App\Form\DemandeType;
use App\Service\DemandeNotifier;
use App\Service\PieceJointeStorage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

final class DemandeController extends AbstractController
{
    #[Route('/diagnostic', name: 'app_diagnostic', defaults: ['type' => 'diagnostic'], methods: ['GET', 'POST'])]
    #[Route('/devis', name: 'app_devis', defaults: ['type' => 'devis'], methods: ['GET', 'POST'])]
    public function demande(
        string $type,
        Request $request,
        EntityManagerInterface $em,
        PieceJointeStorage $stockage,
        DemandeNotifier $notifier,
        RateLimiterFactoryInterface $demandeLimiter,
    ): Response {
        $demande = (new DemandeDevis())->setType($type);
        $form = $this->createForm(DemandeType::class, $demande);
        $form->handleRequest($request);
        $route = (string) $request->attributes->get('_route');

        if ($form->isSubmitted() && $form->isValid()) {
            // Champ piège rempli : c'est un robot. On fait semblant que tout va bien.
            if ($form->get('siteWeb')->getData()) {
                $this->addFlash('success', 'Merci, votre demande a bien été envoyée.');

                return $this->redirectToRoute($route);
            }

            $limiteur = $demandeLimiter->create($request->getClientIp() ?? 'inconnu');
            if (!$limiteur->consume()->isAccepted()) {
                $this->addFlash('error', 'Trop de demandes envoyées. Merci de réessayer dans une heure.');

                return $this->redirectToRoute($route);
            }

            foreach ($form->get('prestations')->getData() as $prestation) {
                $demande->addPrestation($prestation);
            }
            foreach ($stockage->stocker($form->get('piecesJointes')->getData() ?? []) as $piece) {
                $demande->addPieceJointe($piece);
            }

            $em->persist($demande);
            $em->flush();
            $notifier->notifier($demande);

            $this->addFlash('success', 'Merci, votre demande a bien été envoyée. Nous vous recontactons rapidement.');

            return $this->redirectToRoute($route);
        }

        return $this->render('demande/form.html.twig', ['form' => $form, 'type' => $type]);
    }
}