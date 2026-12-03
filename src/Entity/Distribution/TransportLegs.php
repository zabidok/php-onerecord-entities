<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\TransportMeansServiceType;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Core\CO2Emissions;
use Zabidok\OneRecordEntities\Entity\Core\TransportMeans;
use Doctrine\ORM\Mapping as ORM;

/**
 * TransportLegs details
 */
#[ORM\Entity]
class TransportLegs extends LogisticsObject
{
    /**
     * Arrival date and time of the leg.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $arrivalDate = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $arrivalLocation = null;

    /**
     * References to CO2Emissions.
     */
    #[ORM\ManyToOne(targetEntity: CO2Emissions::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CO2Emissions $co2Emissions = null;

    /**
     * Departure date and time of the leg.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $departureDate = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $departureLocation = null;

    /**
     * Leg number.
     */
    #[ORM\Column(nullable: true)]
    private ?int $legNumber = null;

    /**
     * Reference to the TransportMeans operating the TransportMovement.
     */
    #[ORM\ManyToOne(targetEntity: TransportMeans::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportMeans $operatingTransportMeans = null;

    /**
     * Airline flight number, or rail/truck/maritime line id.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $transportIdentifier = null;

    /**
     * Type of transport means service, e.g. Aircraftor Truck.
     */
    #[ORM\ManyToOne(targetEntity: TransportMeansServiceType::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?TransportMeansServiceType $transportMeansServiceType = null;

    /**
     * Type of transport means, e.g. 744, RFS.
     */
    #[ORM\Column(nullable: true)]
    private ?string $transportMeansType = null;

    public function getArrivalDate(): ?\DateTimeImmutable
    {
        return $this->arrivalDate;
    }

    public function setArrivalDate(?\DateTimeImmutable $arrivalDate): static
    {
        $this->arrivalDate = $arrivalDate;

        return $this;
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

    public function getCo2Emissions(): ?CO2Emissions
    {
        return $this->co2Emissions;
    }

    public function setCo2Emissions(?CO2Emissions $co2Emissions): static
    {
        $this->co2Emissions = $co2Emissions;

        return $this;
    }

    public function getDepartureDate(): ?\DateTimeImmutable
    {
        return $this->departureDate;
    }

    public function setDepartureDate(?\DateTimeImmutable $departureDate): static
    {
        $this->departureDate = $departureDate;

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

    public function getLegNumber(): ?int
    {
        return $this->legNumber;
    }

    public function setLegNumber(?int $legNumber): static
    {
        $this->legNumber = $legNumber;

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

    public function getTransportIdentifier(): ?string
    {
        return $this->transportIdentifier;
    }

    public function setTransportIdentifier(?string $transportIdentifier): static
    {
        $this->transportIdentifier = $transportIdentifier;

        return $this;
    }

    public function getTransportMeansServiceType(): ?TransportMeansServiceType
    {
        return $this->transportMeansServiceType;
    }

    public function setTransportMeansServiceType(?TransportMeansServiceType $transportMeansServiceType): static
    {
        $this->transportMeansServiceType = $transportMeansServiceType;

        return $this;
    }

    public function getTransportMeansType(): ?string
    {
        return $this->transportMeansType;
    }

    public function setTransportMeansType(?string $transportMeansType): static
    {
        $this->transportMeansType = $transportMeansType;

        return $this;
    }
}
