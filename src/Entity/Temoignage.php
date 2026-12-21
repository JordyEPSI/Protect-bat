<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Temoignage
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column] #[Assert\NotBlank]
    private string $auteur = '';
    public function getAuteur(): string { return $this->auteur; }
    public function setAuteur(string $value): static { $this->auteur = $value; return $this; }
    #[ORM\Column(nullable: true)]
    private ?string $fonction = null;
    public function getFonction(): ?string { return $this->fonction; }
    public function setFonction(?string $value): static { $this->fonction = $value; return $this; }
    #[ORM\Column(type: 'text')] #[Assert\NotBlank]
    private string $contenu = '';
    public function getContenu(): string { return $this->contenu; }
    public function setContenu(string $value): static { $this->contenu = $value; return $this; }
    #[ORM\Column(nullable: true)] #[Assert\Range(min: 1, max: 5)]
    private ?int $note = null;
    public function getNote(): ?int { return $this->note; }
    public function setNote(?int $value): static { $this->note = $value; return $this; }
    #[ORM\Column]
    private bool $publie = false;
    public function getPublie(): bool { return $this->publie; }
    public function setPublie(bool $value): static { $this->publie = $value; return $this; }
}
