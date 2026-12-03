<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;

/**
 * ULDSpecificPiece details
 */
#[ORM\Entity]
class ULDSpecificPiece extends PieceGroup
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?int $slac = null;

    /**
     * Contour code as per IATA ULD Regulation.
     */
    #[ORM\Column(nullable: true)]
    private ?string $uldContourCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $uldSerialNumber = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?string $uldType = null;

    public function getSlac(): ?int
    {
        return $this->slac;
    }

    public function setSlac(?int $slac): static
    {
        $this->slac = $slac;

        return $this;
    }

    public function getUldContourCode(): ?string
    {
        return $this->uldContourCode;
    }

    public function setUldContourCode(?string $uldContourCode): static
    {
        $this->uldContourCode = $uldContourCode;

        return $this;
    }

    public function getUldSerialNumber(): ?string
    {
        return $this->uldSerialNumber;
    }

    public function setUldSerialNumber(?string $uldSerialNumber): static
    {
        $this->uldSerialNumber = $uldSerialNumber;

        return $this;
    }

    public function getUldType(): ?string
    {
        return $this->uldType;
    }

    public function setUldType(?string $uldType): static
    {
        $this->uldType = $uldType;

        return $this;
    }
}
