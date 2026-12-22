<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class ChantierImage
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column] #[Assert\Regex('/^[a-f0-9-]+\.(jpg|jpeg|png|webp)$/i')]
    private string $nomStocke = '';
    public function getNomStocke(): string { return $this->nomStocke; }
    public function setNomStocke(string $value): static { $this->nomStocke = $value; return $this; }
    #[ORM\Column] #[Assert\NotBlank]
    private string $alt = '';
    public function getAlt(): string { return $this->alt; }
    public function setAlt(string $value): static { $this->alt = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $legende = null;
    public function getLegende(): ?string { return $this->legende; }
    public function setLegende(?string $value): static { $this->legende = $value; return $this; }
    #[ORM\Column]
    private int $ordre = 0;
    public function getOrdre(): int { return $this->ordre; }
    public function setOrdre(int $value): static { $this->ordre = $value; return $this; }
    #[ORM\Column] #[Assert\Choice(choices: ['classique', 'avant', 'apres'])]
    private string $type = 'classique';
    public function getType(): string { return $this->type; }
    public function setType(string $value): static { $this->type = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $groupe = null;
    public function getGroupe(): ?string { return $this->groupe; }
    public function setGroupe(?string $value): static { $this->groupe = $value; return $this; }

    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Chantier $chantier = null;
    public function getChantier(): ?Chantier { return $this->chantier; }
    public function setChantier(?Chantier $c): static { $this->chantier = $c; return $this; }
    public function getUrl(): string { return '/uploads/chantiers/'.rawurlencode($this->nomStocke); }
    #[Assert\Callback]
    public function validateGroup(\Symfony\Component\Validator\Context\ExecutionContextInterface $context): void {
        if (($this->type === 'classique' && $this->groupe !== null) || ($this->type !== 'classique' && !$this->groupe))
            $context->buildViolation('Groupe requis uniquement pour les images avant/après.')->atPath('groupe')->addViolation();
    }
}
