<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\LiveAnimals;

use Zabidok\OneRecordEntities\Entity\CodeList\GoodsTypeCode;
use Zabidok\OneRecordEntities\Entity\CodeList\GoodsTypeExtensionCode;
use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Doctrine\ORM\Mapping as ORM;

/**
 * LiveAnimals subclass of Piece
 */
#[ORM\Entity]
class PieceLiveAnimals extends Piece
{
    /**
     * Defined in Resolution Conf. 13.6 and is required for pre-Convention specimens (box 12b).
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $acquisitionDateTime = null;

    /**
     * total number of specimens exported in the current calendar year and the current annual quota for the species concerned (box 11a).
     */
    #[ORM\Column(nullable: true)]
    private ?int $annualQuotaQuantity = null;

    /**
     * Reference to the permits associated with the Live Animals.
     */
    #[ORM\ManyToOne(targetEntity: EpermitConsignment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?EpermitConsignment $associatedEpermit = null;

    /**
     * Operations code ID. Refers to the number of the registered captive-breeding or artificial propagation operation (box 12b).
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $categoryCode = null;

    /**
     * Country of last re-export (box 12a). Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $exportTradeCountry = null;

    /**
     * Appendix number of the convention (I, II or III) (box 1).
     */
    #[ORM\ManyToOne(targetEntity: GoodsTypeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?GoodsTypeCode $goodsTypeCode = null;

    /**
     * Appendix number of the convention (I, II or III) (box 1).
     */
    #[ORM\ManyToOne(targetEntity: GoodsTypeExtensionCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?GoodsTypeExtensionCode $goodsTypeExtensionCode = null;

    /**
     * Issuing date for Origin reference permit or re-export reference Certificate (box 12).
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $originReferencePermitDateTime = null;

    /**
     * identifier of Origin reference permit or re-export reference Certificate (box 12/12a).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $originReferencePermitId = null;

    /**
     * Document type code of origin reference permit or re-export reference Certificate (box 12/12a).
     */
    #[ORM\Column(nullable: true)]
    private ?string $originReferencePermitTypeCode = null;

    /**
     * country of origin (box 12). Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $originTradeCountry = null;

    /**
     * Quantity including units (box 11).
     */
    #[ORM\Column(nullable: true)]
    private ?int $quantityAnimals = null;

    /**
     * Species common name (box 8).
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $speciesCommonName = null;

    /**
     * Species scientific name (box 7).
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $speciesScientificName = null;

    /**
     * Description of specimens, including age and sex if LA (box 9).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $specimenDescription = null;

    /**
     * Description of specimens, CITES type code (box 9).
     */
    #[ORM\Column(nullable: true)]
    private ?string $specimenTypeCode = null;

    public function getAcquisitionDateTime(): ?\DateTimeImmutable
    {
        return $this->acquisitionDateTime;
    }

    public function setAcquisitionDateTime(?\DateTimeImmutable $acquisitionDateTime): static
    {
        $this->acquisitionDateTime = $acquisitionDateTime;

        return $this;
    }

    public function getAnnualQuotaQuantity(): ?int
    {
        return $this->annualQuotaQuantity;
    }

    public function setAnnualQuotaQuantity(?int $annualQuotaQuantity): static
    {
        $this->annualQuotaQuantity = $annualQuotaQuantity;

        return $this;
    }

    public function getAssociatedEpermit(): ?EpermitConsignment
    {
        return $this->associatedEpermit;
    }

    public function setAssociatedEpermit(?EpermitConsignment $associatedEpermit): static
    {
        $this->associatedEpermit = $associatedEpermit;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getCategoryCode(): ?array
    {
        return $this->categoryCode;
    }

    /**
     * @param list<string>|null $categoryCode
     */
    public function setCategoryCode(?array $categoryCode): static
    {
        $this->categoryCode = $categoryCode;

        return $this;
    }

    public function getExportTradeCountry(): ?string
    {
        return $this->exportTradeCountry;
    }

    public function setExportTradeCountry(?string $exportTradeCountry): static
    {
        $this->exportTradeCountry = $exportTradeCountry;

        return $this;
    }

    public function getGoodsTypeCode(): ?GoodsTypeCode
    {
        return $this->goodsTypeCode;
    }

    public function setGoodsTypeCode(?GoodsTypeCode $goodsTypeCode): static
    {
        $this->goodsTypeCode = $goodsTypeCode;

        return $this;
    }

    public function getGoodsTypeExtensionCode(): ?GoodsTypeExtensionCode
    {
        return $this->goodsTypeExtensionCode;
    }

    public function setGoodsTypeExtensionCode(?GoodsTypeExtensionCode $goodsTypeExtensionCode): static
    {
        $this->goodsTypeExtensionCode = $goodsTypeExtensionCode;

        return $this;
    }

    public function getOriginReferencePermitDateTime(): ?\DateTimeImmutable
    {
        return $this->originReferencePermitDateTime;
    }

    public function setOriginReferencePermitDateTime(?\DateTimeImmutable $originReferencePermitDateTime): static
    {
        $this->originReferencePermitDateTime = $originReferencePermitDateTime;

        return $this;
    }

    public function getOriginReferencePermitId(): ?string
    {
        return $this->originReferencePermitId;
    }

    public function setOriginReferencePermitId(?string $originReferencePermitId): static
    {
        $this->originReferencePermitId = $originReferencePermitId;

        return $this;
    }

    public function getOriginReferencePermitTypeCode(): ?string
    {
        return $this->originReferencePermitTypeCode;
    }

    public function setOriginReferencePermitTypeCode(?string $originReferencePermitTypeCode): static
    {
        $this->originReferencePermitTypeCode = $originReferencePermitTypeCode;

        return $this;
    }

    public function getOriginTradeCountry(): ?string
    {
        return $this->originTradeCountry;
    }

    public function setOriginTradeCountry(?string $originTradeCountry): static
    {
        $this->originTradeCountry = $originTradeCountry;

        return $this;
    }

    public function getQuantityAnimals(): ?int
    {
        return $this->quantityAnimals;
    }

    public function setQuantityAnimals(?int $quantityAnimals): static
    {
        $this->quantityAnimals = $quantityAnimals;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getSpeciesCommonName(): ?array
    {
        return $this->speciesCommonName;
    }

    /**
     * @param list<string>|null $speciesCommonName
     */
    public function setSpeciesCommonName(?array $speciesCommonName): static
    {
        $this->speciesCommonName = $speciesCommonName;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getSpeciesScientificName(): ?array
    {
        return $this->speciesScientificName;
    }

    /**
     * @param list<string>|null $speciesScientificName
     */
    public function setSpeciesScientificName(?array $speciesScientificName): static
    {
        $this->speciesScientificName = $speciesScientificName;

        return $this;
    }

    public function getSpecimenDescription(): ?string
    {
        return $this->specimenDescription;
    }

    public function setSpecimenDescription(?string $specimenDescription): static
    {
        $this->specimenDescription = $specimenDescription;

        return $this;
    }

    public function getSpecimenTypeCode(): ?string
    {
        return $this->specimenTypeCode;
    }

    public function setSpecimenTypeCode(?string $specimenTypeCode): static
    {
        $this->specimenTypeCode = $specimenTypeCode;

        return $this;
    }
}
