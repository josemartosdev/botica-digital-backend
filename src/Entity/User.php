<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
#[ORM\UniqueConstraint(name: 'uniq_user_email', columns: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private string $email = '';

    #[ORM\Column(length: 120)]
    private string $name = '';

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 20)]
    private string $appRole = 'cliente';

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private string $password = '';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\OneToOne(mappedBy: 'user', targetEntity: PharmacyProfile::class, cascade: ['persist', 'remove'])]
    private ?PharmacyProfile $pharmacyProfile = null;

    #[ORM\OneToMany(mappedBy: 'pharmacy', targetEntity: Medication::class)]
    private Collection $medications;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Reservation::class)]
    private Collection $clientReservations;

    #[ORM\OneToMany(mappedBy: 'pharmacy', targetEntity: Reservation::class)]
    private Collection $pharmacyReservations;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->medications = new ArrayCollection();
        $this->clientReservations = new ArrayCollection();
        $this->pharmacyReservations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = mb_strtolower($email);

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getAppRole(): string
    {
        return $this->appRole;
    }

    public function setAppRole(string $appRole): static
    {
        $this->appRole = $appRole;

        return $this;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        if ($this->appRole === 'farmacia') {
            $roles[] = 'ROLE_FARMACIA';
        }

        if ($this->appRole === 'cliente') {
            $roles[] = 'ROLE_CLIENTE';
        }

        return array_values(array_unique($roles));
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function eraseCredentials(): void
    {
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getPharmacyProfile(): ?PharmacyProfile
    {
        return $this->pharmacyProfile;
    }

    public function setPharmacyProfile(?PharmacyProfile $pharmacyProfile): static
    {
        if ($pharmacyProfile && $pharmacyProfile->getUser() !== $this) {
            $pharmacyProfile->setUser($this);
        }

        $this->pharmacyProfile = $pharmacyProfile;

        return $this;
    }
}
