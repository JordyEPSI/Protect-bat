<?php
namespace App\Service;

use App\Entity\DemandeDevis;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class DemandeNotifier
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
        #[Autowire(env: 'DEMANDES_DESTINATAIRE')] private string $destinataire,
        #[Autowire(env: 'DEMANDES_EXPEDITEUR')] private string $expediteur,
    ) {
    }

    public function notifier(DemandeDevis $demande): void
    {
        $libelle = 'devis' === $demande->getType() ? 'devis' : 'diagnostic';
        $prestations = implode(', ', array_map(
            static fn ($p) => $p->getTitre(),
            $demande->getPrestations()->toArray(),
        )) ?: 'non précisées';
        $nom = str_replace(["\r", "\n"], ' ', $demande->getNom());

        $corps = implode("\n", [
            "Nouvelle demande de $libelle reçue le ".$demande->getCreatedAt()->setTimezone(new \DateTimeZone('Europe/Paris'))->format('d/m/Y à H:i'),
            '',
            'Nom : '.$nom,
            'E-mail : '.$demande->getEmail(),
            'Téléphone : '.$demande->getTelephone(),
            'Ville : '.$demande->getVille(),
            'Adresse du chantier : '.($demande->getAdresse() ?: 'non précisée'),
            'Prestations : '.$prestations,
            'Pièces jointes : '.count($demande->getPiecesJointes()).' (à consulter dans l\'espace d\'administration)',
            '',
            'Message :',
            $demande->getMessage() ?: '(aucun message)',
        ]);

        $email = (new Email())
            ->from($this->expediteur)
            ->to($this->destinataire)
            ->replyTo($demande->getEmail())
            ->subject("Nouvelle demande de $libelle - $nom")
            ->text($corps);

        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            // La demande est déjà enregistrée en base : on ne la perd pas si l'e-mail échoue.
            $this->logger->error('Échec de l\'envoi de la notification de demande : '.$e->getMessage());
        }
    }
}