<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class DemandeDevis
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column] #[Assert\Choice(choices: ['diagnostic', 'devis'])]
    private string $type = 'diagnostic';
    public function getType(): string { return $this->type; }
    public function setType(string $value): static { $this->type = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank, Assert\Length(max: 100)]
    private string $nom = '';
    public function getNom(): string { return $this->nom; }
    public function setNom(string $value): static { $this->nom = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank, Assert\Email]
    private string $email = '';
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $value): static { $this->email = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank]
    private string $telephone = '';
    public function getTelephone(): string { return $this->telephone; }
    public function setTelephone(string $value): static { $this->telephone = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank, Assert\Length(max: 100)]
    private string $ville = '';
    public function getVille(): string { return $this->ville; }
    public function setVille(string $value): static { $this->ville = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $adresse = null;
    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $value): static { $this->adresse = $value; return $this; }
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $message = null;
    public function getMessage(): ?string { return $this->message; }
    public function setMessage(?string $value): static { $this->message = $value; return $this; }
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $value): static { $this->description = $value; return $this; }
    #[ORM\Column] #[Assert\IsTrue]
    private bool $consentementRGPD = false;
    public function getConsentementRGPD(): bool { return $this->consentementRGPD; }
    public function setConsentementRGPD(bool $value): static { $this->consentementRGPD = $value; return $this; }
    #[ORM\Column]
    private string $statut = 'nouveau';
    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $value): static { $this->statut = $value; return $this; }
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); $this->prestations = new ArrayCollection(); $this->piecesJointes = new ArrayCollection(); }

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    #[ORM\ManyToMany(targetEntity: Prestation::class)]
    private Collection $prestations;
    public function getPrestations(): Collection { return $this->prestations; }
    public function addPrestation(Prestation $p): static { if (!$this->prestations->contains($p)) $this->prestations->add($p); return $this; }
    #[ORM\OneToMany(mappedBy: 'demande', targetEntity: PieceJointe::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $piecesJointes;
    public function getPiecesJointes(): Collection { return $this->piecesJointes; }
    public function addPieceJointe(PieceJointe $piece): static {
        if (!$this->piecesJointes->contains($piece)) { $this->piecesJointes->add($piece); $piece->setDemande($this); }
        return $this;
    }
    public function removePieceJointe(PieceJointe $piece): static {
        if ($this->piecesJointes->removeElement($piece) && $piece->getDemande() === $this) $piece->setDemande(null);
        return $this;
    }
}
