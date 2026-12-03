<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Activity;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsActivity;
use Zabidok\OneRecordEntities\Entity\Action\Loading;
use Zabidok\OneRecordEntities\Entity\CodeList\ModeCode;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Core\CO2Emissions;
use Zabidok\OneRecordEntities\Entity\Core\TransportMeans;
use Zabidok\OneRecordEntities\Entity\Embedded\MovementTime;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Zabidok\OneRecordEntities\Generated\Enum\ModeQualifier;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Activity to describe transports, replaces the TransportSegment in v1.1 and above
 */
#[ORM\Entity]
class TransportMovement extends LogisticsActivity
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $arrivalLocation = null;

    /**
     * References to CO2Emissions.
     *
     * @var Collection<int, CO2Emissions>
     */
    #[ORM\ManyToMany(targetEntity: CO2Emissions::class)]
    #[ORM\JoinTable(name: 'transport_movement_co2_emissions')]
    #[ORM\JoinColumn(name: 'transport_movement_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'c_o2_emissions_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $co2Emissions;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $departureLocation = null;

    /**
     * Information about the calculated distance.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $distanceCalculated = null;

    /**
     * Information about the measured distance.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $distanceMeasured = null;

    /**
     * Information about the calculated fuel amount.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $fuelAmountCalculated = null;

    /**
     * Information about the measured fuel amount.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $fuelAmountMeasured = null;

    /**
     * e.g. Kerosene, Diesel, SAF, Electricity [renewable], Electricity [non-renewable].
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $fuelType = null;

    /**
     * References to all actions of type Loading performed for the TransportMovement.
     *
     * @var Collection<int, Loading>
     */
    #[ORM\ManyToMany(targetEntity: Loading::class)]
    #[ORM\JoinTable(name: 'transport_movement_loading_actions')]
    #[ORM\JoinColumn(name: 'transport_movement_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'loading_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $loadingActions;

    /**
     * Mode of transport code, refer to UNECE Rec. 19 https://unece.org/fileadmin/DAM/cefact/recommendations/rec19/rec19_1cf19e.pdf.
     */
    #[ORM\ManyToOne(targetEntity: ModeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ModeCode $modeCode = null;

    /**
     * Pre-Carriage, Main-Carriage or On-Carriage.
     */
    #[ORM\Column(enumType: ModeQualifier::class, nullable: true)]
    private ?ModeQualifier $modeQualifier = null;

    /**
     * Information about times related to the movement (milestone list to be defined).
     *
     * @var Collection<int, MovementTime>
     */
    #[ORM\ManyToMany(targetEntity: MovementTime::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'transport_movement_movement_times')]
    #[ORM\JoinColumn(name: 'transport_movement_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'movement_time_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $movementTimes;

    /**
     * Information about the parties operating this TransportMovement, for example pilot and co-pilot; can also refer to organizations through Party.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'transport_movement_operating_parties')]
    #[ORM\JoinColumn(name: 'transport_movement_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $operatingParties;

    /**
     * Reference to the TransportMeans operating the TransportMovement.
     */
    #[ORM\ManyToOne(targetEntity: TransportMeans::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportMeans $operatingTransportMeans = null;

    /**
     * Seal identifier.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $seal = null;

    /**
     * Airline flight number, or rail/truck/maritime line id.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $transportIdentifier = null;

    public function __construct()
    {
        parent::__construct();
        $this->co2Emissions = new ArrayCollection();
        $this->loadingActions = new ArrayCollection();
        $this->movementTimes = new ArrayCollection();
        $this->operatingParties = new ArrayCollection();
    }

    public function getArrivalLocation(): ?Location
    {
        return $this->arrivalLocation;
    }

    public function setArrivalLocation(?Location $arrivalLocation): static
    {
        $this->arrivalLocation = $arrivalLocation;

        return $this;
    }

    /**
     * @return Collection<int, CO2Emissions>
     */
    public function getCo2Emissions(): Collection
    {
        return $this->co2Emissions;
    }

    public function addCo2Emission(CO2Emissions $co2Emission): static
    {
        if (!$this->co2Emissions->contains($co2Emission)) {
            $this->co2Emissions->add($co2Emission);
        }

        return $this;
    }

    public function removeCo2Emission(CO2Emissions $co2Emission): static
    {
        if ($this->co2Emissions->removeElement($co2Emission) && $this->co2Emissions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('co2Emissions');
        }

        return $this;
    }

    public function getDepartureLocation(): ?Location
    {
        return $this->departureLocation;
    }

    public function setDepartureLocation(?Location $departureLocation): static
    {
        $this->departureLocation = $departureLocation;

        return $this;
    }

    public function getDistanceCalculated(): ?Value
    {
        return $this->distanceCalculated;
    }

    public function setDistanceCalculated(?Value $distanceCalculated): static
    {
        $this->distanceCalculated = $distanceCalculated;

        return $this;
    }

    public function getDistanceMeasured(): ?Value
    {
        return $this->distanceMeasured;
    }

    public function setDistanceMeasured(?Value $distanceMeasured): static
    {
        $this->distanceMeasured = $distanceMeasured;

        return $this;
    }

    public function getFuelAmountCalculated(): ?Value
    {
        return $this->fuelAmountCalculated;
    }

    public function setFuelAmountCalculated(?Value $fuelAmountCalculated): static
    {
        $this->fuelAmountCalculated = $fuelAmountCalculated;

        return $this;
    }

    public function getFuelAmountMeasured(): ?Value
    {
        return $this->fuelAmountMeasured;
    }

    public function setFuelAmountMeasured(?Value $fuelAmountMeasured): static
    {
        $this->fuelAmountMeasured = $fuelAmountMeasured;

        return $this;
    }

    public function getFuelType(): ?string
    {
        return $this->fuelType;
    }

    public function setFuelType(?string $fuelType): static
    {
        $this->fuelType = $fuelType;

        return $this;
    }

    /**
     * @return Collection<int, Loading>
     */
    public function getLoadingActions(): Collection
    {
        return $this->loadingActions;
    }

    public function addLoadingAction(Loading $loadingAction): static
    {
        if (!$this->loadingActions->contains($loadingAction)) {
            $this->loadingActions->add($loadingAction);
        }

        return $this;
    }

    public function removeLoadingAction(Loading $loadingAction): static
    {
        if ($this->loadingActions->removeElement($loadingAction) && $this->loadingActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('loadingActions');
        }

        return $this;
    }

    public function getModeCode(): ?ModeCode
    {
        return $this->modeCode;
    }

    public function setModeCode(?ModeCode $modeCode): static
    {
        $this->modeCode = $modeCode;

        return $this;
    }

    public function getModeQualifier(): ?ModeQualifier
    {
        return $this->modeQualifier;
    }

    public function setModeQualifier(?ModeQualifier $modeQualifier): static
    {
        $this->modeQualifier = $modeQualifier;

        return $this;
    }

    /**
     * @return Collection<int, MovementTime>
     */
    public function getMovementTimes(): Collection
    {
        return $this->movementTimes;
    }

    public function addMovementTime(MovementTime $movementTime): static
    {
        if (!$this->movementTimes->contains($movementTime)) {
            $this->movementTimes->add($movementTime);
        }

        return $this;
    }

    public function removeMovementTime(MovementTime $movementTime): static
    {
        if ($this->movementTimes->removeElement($movementTime) && $this->movementTimes->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('movementTimes');
        }

        return $this;
    }

    /**
     * @return Collection<int, Party>
     */
    public function getOperatingParties(): Collection
    {
        return $this->operatingParties;
    }

    public function addOperatingParty(Party $operatingParty): static
    {
        if (!$this->operatingParties->contains($operatingParty)) {
            $this->operatingParties->add($operatingParty);
        }

        return $this;
    }

    public function removeOperatingParty(Party $operatingParty): static
    {
        if ($this->operatingParties->removeElement($operatingParty) && $this->operatingParties->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('operatingParties');
        }

        return $this;
    }

    public function getOperatingTransportMeans(): ?TransportMeans
    {
        return $this->operatingTransportMeans;
    }

    public function setOperatingTransportMeans(?TransportMeans $operatingTransportMeans): static
    {
        $this->operatingTransportMeans = $operatingTransportMeans;

        return $this;
    }

    public function getSeal(): ?string
    {
        return $this->seal;
    }

    public function setSeal(?string $seal): static
    {
        $this->seal = $seal;

        return $this;
    }

    public function getTransportIdentifier(): ?string
    {
        return $this->transportIdentifier;
    }

    public function setTransportIdentifier(?string $transportIdentifier): static
    {
        $this->transportIdentifier = $transportIdentifier;

        return $this;
    }
}
