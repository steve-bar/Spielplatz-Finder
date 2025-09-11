<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ApiResource(
    operations: [
        new Get(
            security: "is_granted('ROLE_ADMIN')"
        )
    ],
    normalizationContext: ['groups' => ['spielplatz:read']],
    denormalizationContext: ['groups' => ['spielplatz:write']]
)]
class Metadata
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Spielplatz::class, inversedBy: 'metadata')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Spielplatz $spielplatz = null;

    #[ORM\Column]
    #[Groups(['spielplatz:read'])]
    private bool $slide = false;

    #[ORM\Column]
    #[Groups(['spielplatz:read'])]
    private bool $sandbox = false;

    #[ORM\Column]
    #[Groups(['spielplatz:read'])]
    private bool $wc = false;

    #[ORM\Column]
    #[Groups(['spielplatz:read'])]
    private bool $cafe = false;

    #[ORM\Column(name: 'football_field')]
    #[Groups(['spielplatz:read'])]
    private bool $footballField = false;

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

    public function hasSlide(): bool
    {
        return $this->slide;
    }

    public function setSlide(bool $slide): self
    {
        $this->slide = $slide;
        return $this;
    }

    public function hasSandbox(): bool
    {
        return $this->sandbox;
    }

    public function setSandbox(bool $sandbox): self
    {
        $this->sandbox = $sandbox;
        return $this;
    }

    public function hasWc(): bool
    {
        return $this->wc;
    }

    public function setWc(bool $wc): self
    {
        $this->wc = $wc;
        return $this;
    }

    public function hasCafe(): bool
    {
        return $this->cafe;
    }

    public function setCafe(bool $cafe): self
    {
        $this->cafe = $cafe;
        return $this;
    }

    public function hasFootballField(): bool
    {
        return $this->football_field;
    }

    public function setFootballField(bool $football_field): self
    {
        $this->football_field = $football_field;
        return $this;
    }
}
