<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Activity\TransportMovement;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Transport means details
 */
#[ORM\Entity]
class TransportMeans extends PhysicalLogisticsObject
{
    /**
     * Transport Movement on which the Transport Means is used.
     */
    #[ORM\ManyToOne(targetEntity: TransportMovement::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportMovement $operatedTransportMovement = null;

    /**
     * Company operating the transport means.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $transportOrganization = null;

    /**
     * Required for some CO2 calculations.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $typicalCo2Coefficient = null;

    /**
     * Typical fuel consumption (e.g. 2 L / 1 nm).
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $typicalFuelConsumption = null;

    /**
     * Model or make of the vehicle (e.g. A33-3).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $vehicleModel = null;

    /**
     * Vehicle identification - e.g. aircraft registration number.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $vehicleRegistration = null;

    /**
     * Size of the vehicle - free text.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $vehicleSize = null;

    /**
     * Vehicle or container type. Refer UNECE28, e.g. 4.. - Aircraft, type unknown.For Air refer to IATA Standard Schedules Information Manual in section ATA/IATA Aircraft Types.
     */
    #[ORM\Column(nullable: true)]
    private ?string $vehicleType = null;

    public function getOperatedTransportMovement(): ?TransportMovement
    {
        return $this->operatedTransportMovement;
    }

    public function setOperatedTransportMovement(?TransportMovement $operatedTransportMovement): static
    {
        $this->operatedTransportMovement = $operatedTransportMovement;

        return $this;
    }

    public function getTransportOrganization(): ?Organization
    {
        return $this->transportOrganization;
    }

    public function setTransportOrganization(?Organization $transportOrganization): static
    {
        $this->transportOrganization = $transportOrganization;

        return $this;
    }

    public function getTypicalCo2Coefficient(): ?Value
    {
        return $this->typicalCo2Coefficient;
    }

    public function setTypicalCo2Coefficient(?Value $typicalCo2Coefficient): static
    {
        $this->typicalCo2Coefficient = $typicalCo2Coefficient;

        return $this;
    }

    public function getTypicalFuelConsumption(): ?Value
    {
        return $this->typicalFuelConsumption;
    }

    public function setTypicalFuelConsumption(?Value $typicalFuelConsumption): static
    {
        $this->typicalFuelConsumption = $typicalFuelConsumption;

        return $this;
    }

    public function getVehicleModel(): ?string
    {
        return $this->vehicleModel;
    }

    public function setVehicleModel(?string $vehicleModel): static
    {
        $this->vehicleModel = $vehicleModel;

        return $this;
    }

    public function getVehicleRegistration(): ?string
    {
        return $this->vehicleRegistration;
    }

    public function setVehicleRegistration(?string $vehicleRegistration): static
    {
        $this->vehicleRegistration = $vehicleRegistration;

        return $this;
    }

    public function getVehicleSize(): ?string
    {
        return $this->vehicleSize;
    }

    public function setVehicleSize(?string $vehicleSize): static
    {
        $this->vehicleSize = $vehicleSize;

        return $this;
    }

    public function getVehicleType(): ?string
    {
        return $this->vehicleType;
    }

    public function setVehicleType(?string $vehicleType): static
    {
        $this->vehicleType = $vehicleType;

        return $this;
    }
}
