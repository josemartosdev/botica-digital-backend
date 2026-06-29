<?php

namespace App\Entity;

use App\Repository\PharmacyProfileRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PharmacyProfileRepository::class)]
#[ORM\Table(name: 'pharmacy_profiles')]
class PharmacyProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'pharmacyProfile')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(length: 140)]
    private string $pharmacyName = '';

    #[ORM\Column(length: 120)]
    private string $managerName = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getPharmacyName(): string
    {
        return $this->pharmacyName;
    }

    public function setPharmacyName(string $pharmacyName): static
    {
        $this->pharmacyName = $pharmacyName;

        return $this;
    }

    public function getManagerName(): string
    {
        return $this->managerName;
    }

    public function setManagerName(string $managerName): static
    {
        $this->managerName = $managerName;

        return $this;
    }
}
