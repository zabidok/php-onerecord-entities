<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Activity\UnitComposition;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Common loading unit/container details
 */
#[ORM\Entity]
class LoadingUnit extends PhysicalLogisticsObject
{
    /**
     * Domain :LoadingUnit.
     */
    #[ORM\ManyToOne(targetEntity: UnitComposition::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?UnitComposition $inUnitComposition = null;

    /**
     * Remarks or Supplement Information.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $remarks = null;

    /**
     * Tare weight of the empty ULD.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $tareWeight = null;

    public function getInUnitComposition(): ?UnitComposition
    {
        return $this->inUnitComposition;
    }

    public function setInUnitComposition(?UnitComposition $inUnitComposition): static
    {
        $this->inUnitComposition = $inUnitComposition;

        return $this;
    }

    public function getRemarks(): ?string
    {
        return $this->remarks;
    }

    public function setRemarks(?string $remarks): static
    {
        $this->remarks = $remarks;

        return $this;
    }

    public function getTareWeight(): ?Value
    {
        return $this->tareWeight;
    }

    public function setTareWeight(?Value $tareWeight): static
    {
        $this->tareWeight = $tareWeight;

        return $this;
    }
}
