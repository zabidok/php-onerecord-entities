<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Measurements details for Sensors, either generic or geolocation measurements are recorded
 */
#[ORM\Entity]
class Measurement
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Timestamp for the measurement.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $measurementTimestamp = null;

    /**
     * Information about all non-Geolocation values of the measurement.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $measurementValue = null;

    /**
     * Reference to the Geolocation recorded of the measurement.
     */
    #[ORM\ManyToOne(targetEntity: Geolocation::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Geolocation $recordedGeolocation = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getMeasurementTimestamp(): ?\DateTimeImmutable
    {
        return $this->measurementTimestamp;
    }

    public function setMeasurementTimestamp(?\DateTimeImmutable $measurementTimestamp): static
    {
        $this->measurementTimestamp = $measurementTimestamp;

        return $this;
    }

    public function getMeasurementValue(): ?Value
    {
        return $this->measurementValue;
    }

    public function setMeasurementValue(?Value $measurementValue): static
    {
        $this->measurementValue = $measurementValue;

        return $this;
    }

    public function getRecordedGeolocation(): ?Geolocation
    {
        return $this->recordedGeolocation;
    }

    public function setRecordedGeolocation(?Geolocation $recordedGeolocation): static
    {
        $this->recordedGeolocation = $recordedGeolocation;

        return $this;
    }
}
