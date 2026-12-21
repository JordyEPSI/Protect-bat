<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{ArrayCollection, Collection};
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class User implements \Symfony\Component\Security\Core\User\UserInterface, \Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    public function getId(): ?int { return $this->id; }
    #[ORM\Column(unique: true,)] #[Assert\NotBlank, Assert\Email]
    private string $email = '';
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $value): static { $this->email = $value; return $this; }
    #[ORM\Column]
    private string $password = '';
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $value): static { $this->password = $value; return $this; }

    #[ORM\Column(type: 'json')]
    private array $roles = ['ROLE_ADMIN'];
    public function getRoles(): array { return array_values(array_unique($this->roles)); }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }
    public function getUserIdentifier(): string { return $this->email; }
    public function eraseCredentials(): void {}
}
