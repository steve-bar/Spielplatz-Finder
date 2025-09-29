<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ApiResource(
    operations: [
        new Get(
            security: "is_granted('PUBLIC_ACCESS')",
            openapi: [
                'summary' => 'Get playground coordinates',
                'description' => 'Retrieves coordinate information for a specific playground'
            ]
        ),
        new GetCollection(
            security: "is_granted('PUBLIC_ACCESS')",
            openapi: [
                'summary' => 'Get all playground coordinates',
                'description' => 'Retrieves coordinates for all playgrounds with optional distance filtering'
            ],
            paginationEnabled: true,
            paginationItemsPerPage: 50
        )
    ],
    normalizationContext: ['groups' => ['spielplatz:read']],
    denormalizationContext: ['groups' => ['spielplatz:write']]
)]
#[ApiFilter(DistanceFilter::class)]
class Koordinates
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Spielplatz::class, inversedBy: 'koordinates')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Spielplatz $spielplatz = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 8)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    #[Assert\NotNull]
    #[Assert\Range(
        min: -90,
        max: 90,
        notInRangeMessage: 'Latitude must be between {{ min }} and {{ max }}'
    )]
    private ?string $latitude = null;

    #[ORM\Column(type: 'decimal', precision: 11, scale: 8)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    #[Assert\NotNull]
    #[Assert\Range(
        min: -180,
        max: 180,
        notInRangeMessage: 'Longitude must be between {{ min }} and {{ max }}'
    )]
    private ?string $longitude = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    private ?string $address = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    #[Assert\Length(
        max: 10,
        maxMessage: 'The postal code cannot be longer than {{ limit }} characters'
    )]
    private ?string $postalCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    private ?string $city = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSpielplatz(): ?Spielplatz
    {
        return $this->spielplatz;
    }

    public function setSpielplatz(Spielplatz $spielplatz): self
    {
        $this->spielplatz = $spielplatz;
        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(string $latitude): self
    {
        $this->latitude = $latitude;
        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(string $longitude): self
    {
        $this->longitude = $longitude;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): self
    {
        $this->postalCode = $postalCode;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }
}
