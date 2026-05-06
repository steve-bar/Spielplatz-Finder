<?php
namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ApiResource(
    operations: [
        new GetCollection(
            description: 'Retrieves the collection of Playground resources',
            openapi: [
                'summary' => 'Retrieves the collection of Playgrounds',
                'description' => 'Retrieves the collection of Playgrounds with optional filtering by facilities'
            ],
            security: "is_granted('PUBLIC_ACCESS')",
            paginationItemsPerPage: 20,
            paginationMaximumItemsPerPage: 50,
            cache: [
                'max_age' => 3600,
                'public' => true,
                'vary' => ['Authorization', 'Accept-Language']
            ]
        ),
        new Get(
            description: 'Retrieves a Playground resource',
            openapi: [
                'summary' => 'Retrieves a specific Playground',
                'description' => 'Retrieves detailed information about a specific playground and its facilities'
            ],
            security: "is_granted('PUBLIC_ACCESS')",
            cache: ['max_age' => 3600, 'public' => true]
        ),
        new Put(
            security: "is_granted('ROLE_ADMIN')",
            validationContext: ['groups' => ['Default', 'spielplatz:write']],
            denormalizationContext: ['groups' => ['spielplatz:write']]
        ),
        new Delete(
            security: "is_granted('ROLE_ADMIN')",
            validate: false
        )
    ],
    normalizationContext: ['groups' => ['spielplatz:read']],
    denormalizationContext: ['groups' => ['spielplatz:write']]
)]
#[ApiFilter(SearchFilter::class, properties: ['name' => 'partial'])]
#[ApiFilter(BooleanFilter::class, properties: [
    'metadata.slide',
    'metadata.sandbox',
    'metadata.wc',
    'metadata.cafe',
    'metadata.football_field'
])]
class Spielplatz
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['spielplatz:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    #[Assert\NotBlank(message: 'The name cannot be blank')]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'The name must be at least {{ limit }} characters long',
        maxMessage: 'The name cannot be longer than {{ limit }} characters'
    )]
    #[UniqueSpielplatzName]
    private ?string $name = null;

    #[ORM\OneToOne(targetEntity: Metadata::class, mappedBy: 'spielplatz', cascade: ['persist', 'remove'])]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    private ?Metadata $metadata = null;

    #[ORM\OneToOne(targetEntity: Koordinates::class, mappedBy: 'spielplatz', cascade: ['persist', 'remove'])]
    #[Groups(['spielplatz:read', 'spielplatz:write'])]
    private ?Koordinates $koordinates = null;

    public function __construct()
    {
        $this->metadata = new Metadata();
        $this->metadata->setSpielplatz($this);
        
        $this->koordinates = new Koordinates();
        $this->koordinates->setSpielplatz($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getMetadata(): ?Metadata
    {
        return $this->metadata;
    }

    public function setMetadata(Metadata $metadata): self
    {
        if ($metadata->getSpielplatz() !== $this) {
            $metadata->setSpielplatz($this);
        }

        $this->metadata = $metadata;
        return $this;
    }

    public function getKoordinates(): ?Koordinates
    {
        return $this->koordinates;
    }

    public function setKoordinates(Koordinates $koordinates): self
    {
        if ($koordinates->getSpielplatz() !== $this) {
            $koordinates->setSpielplatz($this);
        }

        $this->koordinates = $koordinates;
        return $this;
    }
}
