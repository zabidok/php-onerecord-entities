<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dangerous Goods subtype of Piece
 */
#[ORM\Entity]
class PieceDg extends Piece
{
    /**
     * A statement identifying that the dangerous goods listed above are all contained in the same outer packaging. Takes the form All packed in one aaaa (description of packaging type) x nn (number of packages). Applies to air transport only. (Air).
     */
    #[ORM\Column(nullable: true)]
    private ?bool $allPackedInOneIndicator = null;

    /**
     * Reference to the Dangerous Goods declaration.
     */
    #[ORM\ManyToOne(targetEntity: DgDeclaration::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?DgDeclaration $dgDeclaration = null;

    /**
     * Applies to fissile material only, other than fissile excepted. A numeric value expressed to one decimal place preceded by the letters CSI.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $overpackCriticalitySafetyIndexNumeric = null;

    /**
     * Overpack indicator.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $overpackIndicator = null;

    /**
     * A single number assigned to a package, overpack or freight container to provide control over radiation exposure.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $overpackT1 = null;

    /**
     * Identifies the Logistic Unit package type. UN Recommendation on Transport of Dangerous Goods, Model Regulations.
     */
    #[ORM\Column(nullable: true)]
    private ?string $overpackTypeCode = null;

    /**
     * Most instances of all packed in one will require the addition of the Q value which  1. Applies to air transport only. (Air).
     */
    #[ORM\Column(nullable: true)]
    private ?float $qValueNumeric = null;

    public function isAllPackedInOneIndicator(): ?bool
    {
        return $this->allPackedInOneIndicator;
    }

    public function setAllPackedInOneIndicator(?bool $allPackedInOneIndicator): static
    {
        $this->allPackedInOneIndicator = $allPackedInOneIndicator;

        return $this;
    }

    public function getDgDeclaration(): ?DgDeclaration
    {
        return $this->dgDeclaration;
    }

    public function setDgDeclaration(?DgDeclaration $dgDeclaration): static
    {
        $this->dgDeclaration = $dgDeclaration;

        return $this;
    }

    public function getOverpackCriticalitySafetyIndexNumeric(): ?string
    {
        return $this->overpackCriticalitySafetyIndexNumeric;
    }

    public function setOverpackCriticalitySafetyIndexNumeric(?string $overpackCriticalitySafetyIndexNumeric): static
    {
        $this->overpackCriticalitySafetyIndexNumeric = $overpackCriticalitySafetyIndexNumeric;

        return $this;
    }

    public function isOverpackIndicator(): ?bool
    {
        return $this->overpackIndicator;
    }

    public function setOverpackIndicator(?bool $overpackIndicator): static
    {
        $this->overpackIndicator = $overpackIndicator;

        return $this;
    }

    public function isOverpackT1(): ?bool
    {
        return $this->overpackT1;
    }

    public function setOverpackT1(?bool $overpackT1): static
    {
        $this->overpackT1 = $overpackT1;

        return $this;
    }

    public function getOverpackTypeCode(): ?string
    {
        return $this->overpackTypeCode;
    }

    public function setOverpackTypeCode(?string $overpackTypeCode): static
    {
        $this->overpackTypeCode = $overpackTypeCode;

        return $this;
    }

    public function getQValueNumeric(): ?float
    {
        return $this->qValueNumeric;
    }

    public function setQValueNumeric(?float $qValueNumeric): static
    {
        $this->qValueNumeric = $qValueNumeric;

        return $this;
    }
}
