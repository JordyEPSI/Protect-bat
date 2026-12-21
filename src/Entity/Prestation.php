<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Prestation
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
    #[ORM\Column(type: 'text')]
    private string $description = '';
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): static { $this->description = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $icone = null;
    public function getIcone(): ?string { return $this->icone; }
    public function setIcone(?string $value): static { $this->icone = $value; return $this; }
    #[ORM\Column]
    private int $ordre = 0;
    public function getOrdre(): int { return $this->ordre; }
    public function setOrdre(int $value): static { $this->ordre = $value; return $this; }
    #[ORM\Column]
    private bool $publie = false;
    public function getPublie(): bool { return $this->publie; }
    public function setPublie(bool $value): static { $this->publie = $value; return $this; }
}
