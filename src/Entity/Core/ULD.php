<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\CodeList\DemurrageCode;
use Zabidok\OneRecordEntities\Entity\CodeList\ULDConditionCode;
use Zabidok\OneRecordEntities\Entity\CodeList\ULDLoadingIndicator;
use Zabidok\OneRecordEntities\Entity\Common\LoadingUnit;
use Doctrine\ORM\Mapping as ORM;

/**
 * Unit Load Device details
 */
#[ORM\Entity]
class ULD extends LoadingUnit
{
    /**
     * US / ATA Unit Load Device type code e.g. M2.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $ataDesignator = null;

    /**
     * Indicates if the ULD is Damaged.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $damageFlag = null;

    /**
     * Contains three designator of demurrage code, refer to RP 1654 (BCC, HHH, XXX, ZZZ).
     */
    #[ORM\ManyToOne(targetEntity: DemurrageCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?DemurrageCode $demurrageCode = null;

    /**
     * ULD height or loading limitation code. Refer CXML Code List 1.47,  e.g. R - ULD Height above 244 centimetres.
     */
    #[ORM\ManyToOne(targetEntity: ULDLoadingIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ULDLoadingIndicator $loadingIndicator = null;

    /**
     * Number of doors.
     */
    #[ORM\Column(nullable: true)]
    private ?int $numberOfDoors = null;

    /**
     * Number of fittings.
     */
    #[ORM\Column(nullable: true)]
    private ?int $numberOfFittings = null;

    /**
     * Number of nets.
     */
    #[ORM\Column(nullable: true)]
    private ?int $numberOfNets = null;

    /**
     * Number of straps.
     */
    #[ORM\Column(nullable: true)]
    private ?int $numberOfStraps = null;

    /**
     * Contains two designator codes of ODLN or Operational Damage Limit Notices. ODLN code is used to define type of damage after visually check the serviceability of ULDs section 7, Standard Specifications 4/3 or 4/4 in ULD Regulations.
     */
    #[ORM\Column(nullable: true)]
    private ?string $odlnCode = null;

    /**
     * Owner code of the ULD in aa, an or na format - owner can be an airline or leasing company.
     */
    #[ORM\Column(nullable: true)]
    private ?string $ownerCode = null;

    /**
     * ULD seal number if applicable.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $sealNumber = null;

    /**
     * Designator of serviceability condition e.g. SER or DAM.
     */
    #[ORM\ManyToOne(targetEntity: ULDConditionCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ULDConditionCode $serviceabilityCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $uldSerialNumber = null;

    /**
     * Standard Unit Load Device type code e.g. AKE - Certified Container - Contoured. Refer to IATA ULD Technical Manual.
     */
    #[ORM\Column(nullable: true)]
    private ?string $uldTypeCode = null;

    public function getAtaDesignator(): ?string
    {
        return $this->ataDesignator;
    }

    public function setAtaDesignator(?string $ataDesignator): static
    {
        $this->ataDesignator = $ataDesignator;

        return $this;
    }

    public function isDamageFlag(): ?bool
    {
        return $this->damageFlag;
    }

    public function setDamageFlag(?bool $damageFlag): static
    {
        $this->damageFlag = $damageFlag;

        return $this;
    }

    public function getDemurrageCode(): ?DemurrageCode
    {
        return $this->demurrageCode;
    }

    public function setDemurrageCode(?DemurrageCode $demurrageCode): static
    {
        $this->demurrageCode = $demurrageCode;

        return $this;
    }

    public function getLoadingIndicator(): ?ULDLoadingIndicator
    {
        return $this->loadingIndicator;
    }

    public function setLoadingIndicator(?ULDLoadingIndicator $loadingIndicator): static
    {
        $this->loadingIndicator = $loadingIndicator;

        return $this;
    }

    public function getNumberOfDoors(): ?int
    {
        return $this->numberOfDoors;
    }

    public function setNumberOfDoors(?int $numberOfDoors): static
    {
        $this->numberOfDoors = $numberOfDoors;

        return $this;
    }

    public function getNumberOfFittings(): ?int
    {
        return $this->numberOfFittings;
    }

    public function setNumberOfFittings(?int $numberOfFittings): static
    {
        $this->numberOfFittings = $numberOfFittings;

        return $this;
    }

    public function getNumberOfNets(): ?int
    {
        return $this->numberOfNets;
    }

    public function setNumberOfNets(?int $numberOfNets): static
    {
        $this->numberOfNets = $numberOfNets;

        return $this;
    }

    public function getNumberOfStraps(): ?int
    {
        return $this->numberOfStraps;
    }

    public function setNumberOfStraps(?int $numberOfStraps): static
    {
        $this->numberOfStraps = $numberOfStraps;

        return $this;
    }

    public function getOdlnCode(): ?string
    {
        return $this->odlnCode;
    }

    public function setOdlnCode(?string $odlnCode): static
    {
        $this->odlnCode = $odlnCode;

        return $this;
    }

    public function getOwnerCode(): ?string
    {
        return $this->ownerCode;
    }

    public function setOwnerCode(?string $ownerCode): static
    {
        $this->ownerCode = $ownerCode;

        return $this;
    }

    public function getSealNumber(): ?string
    {
        return $this->sealNumber;
    }

    public function setSealNumber(?string $sealNumber): static
    {
        $this->sealNumber = $sealNumber;

        return $this;
    }

    public function getServiceabilityCode(): ?ULDConditionCode
    {
        return $this->serviceabilityCode;
    }

    public function setServiceabilityCode(?ULDConditionCode $serviceabilityCode): static
    {
        $this->serviceabilityCode = $serviceabilityCode;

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

    public function getUldTypeCode(): ?string
    {
        return $this->uldTypeCode;
    }

    public function setUldTypeCode(?string $uldTypeCode): static
    {
        $this->uldTypeCode = $uldTypeCode;

        return $this;
    }
}
