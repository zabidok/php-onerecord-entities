<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\Measurement;
use Zabidok\OneRecordEntities\Entity\Enum\SensorType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Sensor details and measurements, linked to Connected Devices
 */
#[ORM\Entity]
class Sensor extends PhysicalLogisticsObject
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Reference to the Measurements recorded by the Sensor.
     *
     * @var Collection<int, Measurement>
     */
    #[ORM\ManyToMany(targetEntity: Measurement::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'sensor_measurements')]
    #[ORM\JoinColumn(name: 'sensor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'measurement_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $measurements;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $name = null;

    /**
     * Reference to the IoT Device to which the sensor is linked.
     */
    #[ORM\ManyToOne(targetEntity: IotDevice::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?IotDevice $partOfIotDevice = null;

    /**
     * Type of sensor as described in Interactive Cargo Recommended Practice.
     */
    #[ORM\ManyToOne(targetEntity: SensorType::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?SensorType $sensorType = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $serialNumber = null;

    public function __construct()
    {
        parent::__construct();
        $this->measurements = new ArrayCollection();
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Measurement>
     */
    public function getMeasurements(): Collection
    {
        return $this->measurements;
    }

    public function addMeasurement(Measurement $measurement): static
    {
        if (!$this->measurements->contains($measurement)) {
            $this->measurements->add($measurement);
        }

        return $this;
    }

    public function removeMeasurement(Measurement $measurement): static
    {
        if ($this->measurements->removeElement($measurement) && $this->measurements->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('measurements');
        }

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPartOfIotDevice(): ?IotDevice
    {
        return $this->partOfIotDevice;
    }

    public function setPartOfIotDevice(?IotDevice $partOfIotDevice): static
    {
        $this->partOfIotDevice = $partOfIotDevice;

        return $this;
    }

    public function getSensorType(): ?SensorType
    {
        return $this->sensorType;
    }

    public function setSensorType(?SensorType $sensorType): static
    {
        $this->sensorType = $sensorType;

        return $this;
    }

    public function getSerialNumber(): ?string
    {
        return $this->serialNumber;
    }

    public function setSerialNumber(?string $serialNumber): static
    {
        $this->serialNumber = $serialNumber;

        return $this;
    }
}
