<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Company;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * IoT Device details
 */
#[ORM\Entity]
class IotDevice extends PhysicalLogisticsObject
{
    /**
     * Reference to the PhysicalLogisticsObject the IotDevice is attached to.
     */
    #[ORM\ManyToOne(targetEntity: PhysicalLogisticsObject::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?PhysicalLogisticsObject $attachedToObject = null;

    /**
     * Reference to the sensors linked to the device.
     *
     * @var Collection<int, Sensor>
     */
    #[ORM\ManyToMany(targetEntity: Sensor::class)]
    #[ORM\JoinTable(name: 'iot_device_connected_sensors')]
    #[ORM\JoinColumn(name: 'iot_device_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'sensor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $connectedSensors;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Commercial denomination of the device.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $deviceModel = null;

    /**
     * Manufacturing company details and contacts.
     */
    #[ORM\ManyToOne(targetEntity: Company::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Company $manufacturer = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $name = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $serialNumber = null;

    public function __construct()
    {
        parent::__construct();
        $this->connectedSensors = new ArrayCollection();
    }

    public function getAttachedToObject(): ?PhysicalLogisticsObject
    {
        return $this->attachedToObject;
    }

    public function setAttachedToObject(?PhysicalLogisticsObject $attachedToObject): static
    {
        $this->attachedToObject = $attachedToObject;

        return $this;
    }

    /**
     * @return Collection<int, Sensor>
     */
    public function getConnectedSensors(): Collection
    {
        return $this->connectedSensors;
    }

    public function addConnectedSensor(Sensor $connectedSensor): static
    {
        if (!$this->connectedSensors->contains($connectedSensor)) {
            $this->connectedSensors->add($connectedSensor);
        }

        return $this;
    }

    public function removeConnectedSensor(Sensor $connectedSensor): static
    {
        if ($this->connectedSensors->removeElement($connectedSensor) && $this->connectedSensors->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('connectedSensors');
        }

        return $this;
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

    public function getDeviceModel(): ?string
    {
        return $this->deviceModel;
    }

    public function setDeviceModel(?string $deviceModel): static
    {
        $this->deviceModel = $deviceModel;

        return $this;
    }

    public function getManufacturer(): ?Company
    {
        return $this->manufacturer;
    }

    public function setManufacturer(?Company $manufacturer): static
    {
        $this->manufacturer = $manufacturer;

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
