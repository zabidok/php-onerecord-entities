<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Volumetric weight details
 *
 * @deprecated
 */
#[ORM\Entity]
class VolumetricWeight
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Chargeable weight.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $chargeableWeight = null;

    /**
     * Volume to weight conversion factor.
     */
    #[ORM\Column(nullable: true)]
    private ?float $conversionFactor = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getChargeableWeight(): ?Value
    {
        return $this->chargeableWeight;
    }

    public function setChargeableWeight(?Value $chargeableWeight): static
    {
        $this->chargeableWeight = $chargeableWeight;

        return $this;
    }

    public function getConversionFactor(): ?float
    {
        return $this->conversionFactor;
    }

    public function setConversionFactor(?float $conversionFactor): static
    {
        $this->conversionFactor = $conversionFactor;

        return $this;
    }
}
