<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\AircraftPossibilityCode;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * BookingPreferences details
 */
#[ORM\Entity]
class BookingPreferences implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Type of aircraft to be used if any specific requirements (e.g. Pure freighter, etc.).
     */
    #[ORM\ManyToOne(targetEntity: AircraftPossibilityCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?AircraftPossibilityCode $aircraftPossibilityCode = null;

    /**
     * Locations of excluded Via Points.
     *
     * @var Collection<int, Location>
     */
    #[ORM\ManyToMany(targetEntity: Location::class)]
    #[ORM\JoinTable(name: 'booking_preferences_excluded_via_points')]
    #[ORM\JoinColumn(name: 'booking_preferences_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'location_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $excludedViaPoints;

    /**
     * Locations or stations to included in the routing.
     *
     * @var Collection<int, Location>
     */
    #[ORM\ManyToMany(targetEntity: Location::class)]
    #[ORM\JoinTable(name: 'booking_preferences_included_via_points')]
    #[ORM\JoinColumn(name: 'booking_preferences_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'location_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $includedViaPoints;

    /**
     * Maximum number of segments for the transportation of the goods. 1 means direct flight.
     */
    #[ORM\Column(nullable: true)]
    private ?int $maxSegments = null;

    /**
     * When part of the Request it refers to the preferred Transport ID from the customer. When part of the BookingOption (offer or actual booking) it refers to the expected Transport ID or flight.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $preferredTransportId = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $priceReferenceId = null;

    /**
     * Relational collections explicitly set to `[]`; a non-empty collection is never read from here.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $explicitlyEmptyCollections = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->excludedViaPoints = new ArrayCollection();
        $this->includedViaPoints = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getAircraftPossibilityCode(): ?AircraftPossibilityCode
    {
        return $this->aircraftPossibilityCode;
    }

    public function setAircraftPossibilityCode(?AircraftPossibilityCode $aircraftPossibilityCode): static
    {
        $this->aircraftPossibilityCode = $aircraftPossibilityCode;

        return $this;
    }

    /**
     * @return Collection<int, Location>
     */
    public function getExcludedViaPoints(): Collection
    {
        return $this->excludedViaPoints;
    }

    public function addExcludedViaPoint(Location $excludedViaPoint): static
    {
        if (!$this->excludedViaPoints->contains($excludedViaPoint)) {
            $this->excludedViaPoints->add($excludedViaPoint);
        }

        return $this;
    }

    public function removeExcludedViaPoint(Location $excludedViaPoint): static
    {
        if ($this->excludedViaPoints->removeElement($excludedViaPoint) && $this->excludedViaPoints->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('excludedViaPoints');
        }

        return $this;
    }

    /**
     * @return Collection<int, Location>
     */
    public function getIncludedViaPoints(): Collection
    {
        return $this->includedViaPoints;
    }

    public function addIncludedViaPoint(Location $includedViaPoint): static
    {
        if (!$this->includedViaPoints->contains($includedViaPoint)) {
            $this->includedViaPoints->add($includedViaPoint);
        }

        return $this;
    }

    public function removeIncludedViaPoint(Location $includedViaPoint): static
    {
        if ($this->includedViaPoints->removeElement($includedViaPoint) && $this->includedViaPoints->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('includedViaPoints');
        }

        return $this;
    }

    public function getMaxSegments(): ?int
    {
        return $this->maxSegments;
    }

    public function setMaxSegments(?int $maxSegments): static
    {
        $this->maxSegments = $maxSegments;

        return $this;
    }

    public function getPreferredTransportId(): ?string
    {
        return $this->preferredTransportId;
    }

    public function setPreferredTransportId(?string $preferredTransportId): static
    {
        $this->preferredTransportId = $preferredTransportId;

        return $this;
    }

    public function getPriceReferenceId(): ?string
    {
        return $this->priceReferenceId;
    }

    public function setPriceReferenceId(?string $priceReferenceId): static
    {
        $this->priceReferenceId = $priceReferenceId;

        return $this;
    }

    public function isCollectionExplicitlyEmpty(string $propertyName): bool
    {
        return \in_array($propertyName, $this->explicitlyEmptyCollections ?? [], true);
    }

    public function markCollectionExplicitlyEmpty(string $propertyName): static
    {
        if (!$this->isCollectionExplicitlyEmpty($propertyName)) {
            $this->explicitlyEmptyCollections = [...($this->explicitlyEmptyCollections ?? []), $propertyName];
        }

        return $this;
    }

    public function clearCollectionExplicitlyEmpty(string $propertyName): static
    {
        $remaining = array_values(array_filter(
            $this->explicitlyEmptyCollections ?? [],
            static fn (string $name): bool => $name !== $propertyName,
        ));
        $this->explicitlyEmptyCollections = [] === $remaining ? null : $remaining;

        return $this;
    }
}
