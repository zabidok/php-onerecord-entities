<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\RateClassCode;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Ranges details
 */
#[ORM\Entity]
class Ranges
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Maximum quantity.
     */
    #[ORM\Column(nullable: true)]
    private ?float $maximumQuantity = null;

    /**
     * Minimum quantity.
     */
    #[ORM\Column(nullable: true)]
    private ?float $minimumQuantity = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: RateClassCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?RateClassCode $rateClassCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?string $uldRateClassType = null;

    /**
     * Specific commodity code linked to commodity.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $unitBasis = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getMaximumQuantity(): ?float
    {
        return $this->maximumQuantity;
    }

    public function setMaximumQuantity(?float $maximumQuantity): static
    {
        $this->maximumQuantity = $maximumQuantity;

        return $this;
    }

    public function getMinimumQuantity(): ?float
    {
        return $this->minimumQuantity;
    }

    public function setMinimumQuantity(?float $minimumQuantity): static
    {
        $this->minimumQuantity = $minimumQuantity;

        return $this;
    }

    public function getRateClassCode(): ?RateClassCode
    {
        return $this->rateClassCode;
    }

    public function setRateClassCode(?RateClassCode $rateClassCode): static
    {
        $this->rateClassCode = $rateClassCode;

        return $this;
    }

    public function getUldRateClassType(): ?string
    {
        return $this->uldRateClassType;
    }

    public function setUldRateClassType(?string $uldRateClassType): static
    {
        $this->uldRateClassType = $uldRateClassType;

        return $this;
    }

    public function getUnitBasis(): ?string
    {
        return $this->unitBasis;
    }

    public function setUnitBasis(?string $unitBasis): static
    {
        $this->unitBasis = $unitBasis;

        return $this;
    }
}
