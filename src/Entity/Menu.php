<?php
namespace App\Entity;

use App\Repository\MenuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MenuRepository::class)]
class Menu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?float $pricePerPerson = null;

    #[ORM\Column]
    private ?int $minPersons = null;

    #[ORM\Column(nullable: true)]
    private ?int $maxPersons = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'menus')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $traiteur = null;

    #[ORM\OneToMany(mappedBy: 'menu', targetEntity: QuoteRequest::class)]
    private Collection $quoteRequests;

    public function __construct()
    {
        $this->quoteRequests = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getPricePerPerson(): ?float { return $this->pricePerPerson; }
    public function setPricePerPerson(float $pricePerPerson): static { $this->pricePerPerson = $pricePerPerson; return $this; }

    public function getMinPersons(): ?int { return $this->minPersons; }
    public function setMinPersons(int $minPersons): static { $this->minPersons = $minPersons; return $this; }

    public function getMaxPersons(): ?int { return $this->maxPersons; }
    public function setMaxPersons(?int $maxPersons): static { $this->maxPersons = $maxPersons; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }

    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }
    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static { $this->updatedAt = $updatedAt; return $this; }

    public function getTraiteur(): ?User { return $this->traiteur; }
    public function setTraiteur(?User $traiteur): static { $this->traiteur = $traiteur; return $this; }

    public function getQuoteRequests(): Collection { return $this->quoteRequests; }
}
