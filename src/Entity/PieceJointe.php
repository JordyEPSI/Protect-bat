<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class PieceJointe
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column]
    private string $nomOriginal = '';
    public function getNomOriginal(): string { return $this->nomOriginal; }
    public function setNomOriginal(string $value): static { $this->nomOriginal = $value; return $this; }
    #[ORM\Column]
    private string $nomStocke = '';
    public function getNomStocke(): string { return $this->nomStocke; }
    public function setNomStocke(string $value): static { $this->nomStocke = $value; return $this; }
    #[ORM\Column]
    private string $mime = '';
    public function getMime(): string { return $this->mime; }
    public function setMime(string $value): static { $this->mime = $value; return $this; }
    #[ORM\Column] #[Assert\Range(min: 1, max: 5242880)]
    private int $taille = 0;
    public function getTaille(): int { return $this->taille; }
    public function setTaille(int $value): static { $this->taille = $value; return $this; }

    #[ORM\ManyToOne(inversedBy: 'piecesJointes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?DemandeDevis $demande = null;
    public function getDemande(): ?DemandeDevis { return $this->demande; }
    public function setDemande(?DemandeDevis $d): static { $this->demande = $d; return $this; }
}
