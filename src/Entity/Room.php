<?php

namespace App\Entity;

use App\Repository\RoomRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomRepository::class)]
#[ORM\Table(name: 'room')]
class Room
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 100)]
    private ?string $type = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = null;

    #[ORM\Column(name: 'ability')]
    private ?int $ability = null;

    #[ORM\Column(name: 'price_per_hour')]
    private ?float $pricePerHour = null;

    #[ORM\ManyToOne(targetEntity: Space::class, inversedBy: 'rooms')]
    #[ORM\JoinColumn(name: 'space_id', nullable: true)]
    private ?Space $space = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(name: 'call_number', length: 50, nullable: true)]
    private ?string $callNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $location = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getType(): ?string { return $this->type; }
    public function setType(string $type): static { $this->type = $type; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getAbility(): ?int { return $this->ability; }
    public function setAbility(int $ability): static { $this->ability = $ability; return $this; }

    public function getPricePerHour(): ?float { return $this->pricePerHour; }
    public function setPricePerHour(float $pricePerHour): static { $this->pricePerHour = $pricePerHour; return $this; }

    public function getSpace(): ?Space { return $this->space; }
    public function setSpace(?Space $space): static { $this->space = $space; return $this; }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): static { $this->image = $image; return $this; }

    public function getCallNumber(): ?string { return $this->callNumber; }
    public function setCallNumber(?string $callNumber): static { $this->callNumber = $callNumber; return $this; }

    public function getLocation(): ?string { return $this->location; }
    public function setLocation(?string $location): static { $this->location = $location; return $this; }
}