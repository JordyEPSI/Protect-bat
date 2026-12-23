<?php
namespace App\Service;

use App\Entity\PieceJointe;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class PieceJointeStorage
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads/demandes')] private string $dossier,
    ) {
    }

    /**
     * @param UploadedFile[] $fichiers
     * @return PieceJointe[]
     */
    public function stocker(array $fichiers): array
    {
        if (!is_dir($this->dossier) && !mkdir($this->dossier, 0775, true) && !is_dir($this->dossier)) {
            throw new \RuntimeException('Impossible de créer le dossier des pièces jointes.');
        }

        $pieces = [];
        foreach ($fichiers as $fichier) {
            $extension = $fichier->guessExtension() ?: 'bin';
            $nomStocke = bin2hex(random_bytes(16)).'.'.$extension;
            $mime = (string) $fichier->getMimeType();
            $taille = (int) $fichier->getSize();
            $nomOriginal = mb_substr((string) preg_replace('/[^\p{L}\p{N}._ -]/u', '_', $fichier->getClientOriginalName()), 0, 150);

            $fichier->move($this->dossier, $nomStocke);

            $pieces[] = (new PieceJointe())
                ->setNomOriginal($nomOriginal)
                ->setNomStocke($nomStocke)
                ->setMime($mime)
                ->setTaille($taille);
        }

        return $pieces;
    }
}