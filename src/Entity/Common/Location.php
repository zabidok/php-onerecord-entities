<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAction;
use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\Address;
use Zabidok\OneRecordEntities\Entity\Embedded\Geolocation;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Location describes a physical location, e.g. an airport, a warehouse or a truck deck
 */
#[ORM\Entity]
class Location extends PhysicalLogisticsObject
{
    /**
     * Address details.
     */
    #[ORM\ManyToOne(targetEntity: Address::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Address $address = null;

    /**
     * Geolocation details.
     */
    #[ORM\ManyToOne(targetEntity: Geolocation::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Geolocation $geolocation = null;

    /**
     * Location code of airport, freight terminal, seaport, rail station. UN/LOCODE city code (5 letter) or IATA airport code (3 letter).
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $locationCodes = null;

    /**
     * Full name of the location.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $locationName = null;

    /**
     * Location type - e.g. Airport, Freight terminal, Rail station, Seaport, etc.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $locationType = null;

    /**
     * References to the Actions happening at the Location.
     *
     * @var Collection<int, LogisticsAction>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsAction::class)]
    #[ORM\JoinTable(name: 'location_onsite_actions')]
    #[ORM\JoinColumn(name: 'location_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_action_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $onsiteActions;

    /**
     * Reference to the Location this is a Sublocation of.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $subLocationOf = null;

    /**
     * References to Sublocations that describe the Location in more detail.
     *
     * @var Collection<int, Location>
     */
    #[ORM\ManyToMany(targetEntity: Location::class)]
    #[ORM\JoinTable(name: 'location_sub_locations')]
    #[ORM\JoinColumn(name: 'location_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'sub_locations_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $subLocations;

    public function __construct()
    {
        parent::__construct();
        $this->onsiteActions = new ArrayCollection();
        $this->subLocations = new ArrayCollection();
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getGeolocation(): ?Geolocation
    {
        return $this->geolocation;
    }

    public function setGeolocation(?Geolocation $geolocation): static
    {
        $this->geolocation = $geolocation;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getLocationCodes(): ?array
    {
        return $this->locationCodes;
    }

    /**
     * @param list<string>|null $locationCodes
     */
    public function setLocationCodes(?array $locationCodes): static
    {
        $this->locationCodes = $locationCodes;

        return $this;
    }

    public function getLocationName(): ?string
    {
        return $this->locationName;
    }

    public function setLocationName(?string $locationName): static
    {
        $this->locationName = $locationName;

        return $this;
    }

    public function getLocationType(): ?string
    {
        return $this->locationType;
    }

    public function setLocationType(?string $locationType): static
    {
        $this->locationType = $locationType;

        return $this;
    }

    /**
     * @return Collection<int, LogisticsAction>
     */
    public function getOnsiteActions(): Collection
    {
        return $this->onsiteActions;
    }

    public function addOnsiteAction(LogisticsAction $onsiteAction): static
    {
        if (!$this->onsiteActions->contains($onsiteAction)) {
            $this->onsiteActions->add($onsiteAction);
        }

        return $this;
    }

    public function removeOnsiteAction(LogisticsAction $onsiteAction): static
    {
        if ($this->onsiteActions->removeElement($onsiteAction) && $this->onsiteActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('onsiteActions');
        }

        return $this;
    }

    public function getSubLocationOf(): ?Location
    {
        return $this->subLocationOf;
    }

    public function setSubLocationOf(?Location $subLocationOf): static
    {
        $this->subLocationOf = $subLocationOf;

        return $this;
    }

    /**
     * @return Collection<int, Location>
     */
    public function getSubLocations(): Collection
    {
        return $this->subLocations;
    }

    public function addSubLocation(Location $subLocation): static
    {
        if (!$this->subLocations->contains($subLocation)) {
            $this->subLocations->add($subLocation);
        }

        return $this;
    }

    public function removeSubLocation(Location $subLocation): static
    {
        if ($this->subLocations->removeElement($subLocation) && $this->subLocations->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('subLocations');
        }

        return $this;
    }
}
