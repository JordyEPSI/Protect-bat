<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Chantier
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column(unique: true,)] #[Assert\NotBlank]
    private string $slug = '';
    public function getSlug(): string { return $this->slug; }
    public function setSlug(string $value): static { $this->slug = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank]
    private string $titre = '';
    public function getTitre(): string { return $this->titre; }
    public function setTitre(string $value): static { $this->titre = $value; return $this; }
    #[ORM\Column]
    private string $ville = '';
    public function getVille(): string { return $this->ville; }
    public function setVille(string $value): static { $this->ville = $value; return $this; }
    #[ORM\Column]
    private int $annee = 0;
    public function getAnnee(): int { return $this->annee; }
    public function setAnnee(int $value): static { $this->annee = $value; return $this; }
    #[ORM\Column(type: 'text')]
    private string $description = '';
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): static { $this->description = $value; return $this; }
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $travaux = null;
    public function getTravaux(): ?string { return $this->travaux; }
    public function setTravaux(?string $value): static { $this->travaux = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $resistanceThermique = null;
    public function getResistanceThermique(): ?string { return $this->resistanceThermique; }
    public function setResistanceThermique(?string $value): static { $this->resistanceThermique = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $duree = null;
    public function getDuree(): ?string { return $this->duree; }
    public function setDuree(?string $value): static { $this->duree = $value; return $this; }
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $pointsSinguliers = null;
    public function getPointsSinguliers(): ?string { return $this->pointsSinguliers; }
    public function setPointsSinguliers(?string $value): static { $this->pointsSinguliers = $value; return $this; }
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $resultats = null;
    public function getResultats(): ?string { return $this->resultats; }
    public function setResultats(?string $value): static { $this->resultats = $value; return $this; }
    #[ORM\Column]
    private bool $avantCreation = false;
    public function getAvantCreation(): bool { return $this->avantCreation; }
    public function setAvantCreation(bool $value): static { $this->avantCreation = $value; return $this; }
    #[ORM\Column]
    private bool $publie = false;
    public function getPublie(): bool { return $this->publie; }
    public function setPublie(bool $value): static { $this->publie = $value; return $this; }
    public function __construct() { $this->prestations = new ArrayCollection(); $this->images = new ArrayCollection(); $this->createdAt = $this->updatedAt = new \DateTimeImmutable(); }

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
    public function touch(): void { $this->updatedAt = new \DateTimeImmutable(); }

    #[ORM\ManyToMany(targetEntity: Prestation::class)]
    #[ORM\JoinTable(name: 'chantier_prestation')]
    private Collection $prestations;
    public function getPrestations(): Collection { return $this->prestations; }
    public function addPrestation(Prestation $p): static { if (!$this->prestations->contains($p)) $this->prestations->add($p); return $this; }
    public function removePrestation(Prestation $p): static { $this->prestations->removeElement($p); return $this; }

    #[ORM\OneToMany(mappedBy: 'chantier', targetEntity: ChantierImage::class, cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['ordre' => 'ASC', 'id' => 'ASC'])]
    private Collection $images;
    public function getImages(): Collection { return $this->images; }
    public function addImage(ChantierImage $image): static {
        if (!$this->images->contains($image)) { $this->images->add($image); $image->setChantier($this); }
        return $this;
    }
    public function removeImage(ChantierImage $image): static {
        if ($this->images->removeElement($image)) {
            if ($this->couverture === $image) $this->couverture = null;
            if ($image->getChantier() === $this) $image->setChantier(null);
        }
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: ChantierImage::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?ChantierImage $couverture = null;
    public function getCouverture(): ?ChantierImage { return $this->couverture; }
    public function setCouverture(?ChantierImage $image): static {
        if ($image !== null && $image->getChantier() !== $this) throw new \InvalidArgumentException('La couverture doit appartenir au chantier.');
        $this->couverture = $image; return $this;
    }
    public function getImagesClassiques(): Collection {
        return $this->images->filter(fn(ChantierImage $i) => $i->getType() === 'classique');
    }
    public function getPairesAvantApres(): array {
        $pairs = [];
        foreach ($this->images as $image) {
            if ($image->getType() === 'classique' || !$image->getGroupe()) continue;
            $g = $image->getGroupe();
            $pairs[$g] ??= ['avant' => null, 'apres' => null];
            $pairs[$g][$image->getType()] = $image;
        }
        return array_values($pairs);
    }
    #[Assert\Callback]
    public function validateCover(\Symfony\Component\Validator\Context\ExecutionContextInterface $context): void {
        if ($this->couverture && $this->couverture->getChantier() !== $this)
            $context->buildViolation('La couverture doit appartenir au chantier.')->atPath('couverture')->addViolation();
    }
}
