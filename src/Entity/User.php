<?php
namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 50)]
    private ?string $status = 'active';

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\OneToMany(mappedBy: 'traiteur', targetEntity: Menu::class)]
    private Collection $menus;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: QuoteRequest::class)]
    private Collection $clientQuoteRequests;

    #[ORM\OneToMany(mappedBy: 'traiteur', targetEntity: QuoteRequest::class)]
    private Collection $traiteurQuoteRequests;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Review::class)]
    private Collection $clientReviews;

    #[ORM\OneToMany(mappedBy: 'traiteur', targetEntity: Review::class)]
    private Collection $traiteurReviews;

    public function __construct()
    {
        $this->menus = new ArrayCollection();
        $this->clientQuoteRequests = new ArrayCollection();
        $this->traiteurQuoteRequests = new ArrayCollection();
        $this->clientReviews = new ArrayCollection();
        $this->traiteurReviews = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getUserIdentifier(): string { return (string) $this->email; }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }

    public function eraseCredentials(): void { }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }

    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }
    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static { $this->updatedAt = $updatedAt; return $this; }

    public function getMenus(): Collection { return $this->menus; }
    public function getClientQuoteRequests(): Collection { return $this->clientQuoteRequests; }
    public function getTraiteurQuoteRequests(): Collection { return $this->traiteurQuoteRequests; }
    public function getClientReviews(): Collection { return $this->clientReviews; }
    public function getTraiteurReviews(): Collection { return $this->traiteurReviews; }
}
