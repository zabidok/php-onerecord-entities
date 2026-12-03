<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\CurrencyCode;
use Zabidok\OneRecordEntities\Entity\CodeList\DimensionsUnitCode;
use Zabidok\OneRecordEntities\Entity\CodeList\TemperatureUnitCode;
use Zabidok\OneRecordEntities\Entity\CodeList\VolumeUnitCode;
use Zabidok\OneRecordEntities\Entity\CodeList\WeightUnitCode;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * UnitsPreference details
 */
#[ORM\Entity]
class UnitsPreference
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Preferred unit for currency.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?CurrencyCode $currency = null;

    /**
     * Preferred unit for measurement and dimensions.
     */
    #[ORM\ManyToOne(targetEntity: DimensionsUnitCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?DimensionsUnitCode $dimensionsUnit = null;

    /**
     * Preferred unit for temperature.
     */
    #[ORM\ManyToOne(targetEntity: TemperatureUnitCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?TemperatureUnitCode $temperatureUnit = null;

    /**
     * Preferred unit for volume.
     */
    #[ORM\ManyToOne(targetEntity: VolumeUnitCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?VolumeUnitCode $volumeUnit = null;

    /**
     * Preferred unit for weight.
     */
    #[ORM\ManyToOne(targetEntity: WeightUnitCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?WeightUnitCode $weightUnit = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getCurrency(): ?CurrencyCode
    {
        return $this->currency;
    }

    public function setCurrency(?CurrencyCode $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    public function getDimensionsUnit(): ?DimensionsUnitCode
    {
        return $this->dimensionsUnit;
    }

    public function setDimensionsUnit(?DimensionsUnitCode $dimensionsUnit): static
    {
        $this->dimensionsUnit = $dimensionsUnit;

        return $this;
    }

    public function getTemperatureUnit(): ?TemperatureUnitCode
    {
        return $this->temperatureUnit;
    }

    public function setTemperatureUnit(?TemperatureUnitCode $temperatureUnit): static
    {
        $this->temperatureUnit = $temperatureUnit;

        return $this;
    }

    public function getVolumeUnit(): ?VolumeUnitCode
    {
        return $this->volumeUnit;
    }

    public function setVolumeUnit(?VolumeUnitCode $volumeUnit): static
    {
        $this->volumeUnit = $volumeUnit;

        return $this;
    }

    public function getWeightUnit(): ?WeightUnitCode
    {
        return $this->weightUnit;
    }

    public function setWeightUnit(?WeightUnitCode $weightUnit): static
    {
        $this->weightUnit = $weightUnit;

        return $this;
    }
}
