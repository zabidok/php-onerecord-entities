<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\MeasurementUnitCode;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Unit of measurement details
 */
#[ORM\Entity]
class Value
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?float $numericalValue = null;

    /**
     * Unit of measurement as per MeasurementUnitCode codelist. If the code is not present, create an instance of MeasurementUnitCode based on UNECE Rec. 20 Rev. 17e-2021.
     */
    #[ORM\ManyToOne(targetEntity: MeasurementUnitCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?MeasurementUnitCode $unit = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getNumericalValue(): ?float
    {
        return $this->numericalValue;
    }

    public function setNumericalValue(?float $numericalValue): static
    {
        $this->numericalValue = $numericalValue;

        return $this;
    }

    public function getUnit(): ?MeasurementUnitCode
    {
        return $this->unit;
    }

    public function setUnit(?MeasurementUnitCode $unit): static
    {
        $this->unit = $unit;

        return $this;
    }
}
