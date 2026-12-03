<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * CO2 Calculation
 */
#[ORM\Entity]
class CO2Emissions extends LogisticsObject
{
    /**
     * CO2 emissions calculated.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $calculatedEmissions = null;

    /**
     * Reference to the TransportMovement or TransportLegs the CO2Emissions have been calculated for.
     */
    #[ORM\ManyToOne(targetEntity: LogisticsObject::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LogisticsObject $calculationFor = null;

    /**
     * Name of the CO2 calculation method.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $methodName = null;

    /**
     * Version used for the calculation.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $methodVersion = null;

    public function getCalculatedEmissions(): ?Value
    {
        return $this->calculatedEmissions;
    }

    public function setCalculatedEmissions(?Value $calculatedEmissions): static
    {
        $this->calculatedEmissions = $calculatedEmissions;

        return $this;
    }

    public function getCalculationFor(): ?LogisticsObject
    {
        return $this->calculationFor;
    }

    public function setCalculationFor(?LogisticsObject $calculationFor): static
    {
        $this->calculationFor = $calculationFor;

        return $this;
    }

    public function getMethodName(): ?string
    {
        return $this->methodName;
    }

    public function setMethodName(?string $methodName): static
    {
        $this->methodName = $methodName;

        return $this;
    }

    public function getMethodVersion(): ?string
    {
        return $this->methodVersion;
    }

    public function setMethodVersion(?string $methodVersion): static
    {
        $this->methodVersion = $methodVersion;

        return $this;
    }
}
