<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\ULDLoadingIndicator;
use Doctrine\ORM\Mapping as ORM;

/**
 * ULDBasicPiece details
 */
#[ORM\Entity]
class ULDBasicPiece extends PieceGroup
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?int $slac = null;

    /**
     * Indicator related to ULD loading (e.g. Main deck only).
     */
    #[ORM\ManyToOne(targetEntity: ULDLoadingIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ULDLoadingIndicator $uldLoadingIndicator = null;

    public function getSlac(): ?int
    {
        return $this->slac;
    }

    public function setSlac(?int $slac): static
    {
        $this->slac = $slac;

        return $this;
    }

    public function getUldLoadingIndicator(): ?ULDLoadingIndicator
    {
        return $this->uldLoadingIndicator;
    }

    public function setUldLoadingIndicator(?ULDLoadingIndicator $uldLoadingIndicator): static
    {
        $this->uldLoadingIndicator = $uldLoadingIndicator;

        return $this;
    }
}
