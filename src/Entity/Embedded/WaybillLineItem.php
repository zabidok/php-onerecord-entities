<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\BasicRateClassCode;
use Zabidok\OneRecordEntities\Entity\CodeList\RateClassCode;
use Zabidok\OneRecordEntities\Entity\Core\ULD;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Information from AWB Rate Description section as per bullet point 18 - data elements 22A - 22Z from AWB. Data describing Piece and Package parameters to be transmitted per Piece object using pieceReferences; Data describing ULD parameters to be transmitted per ULD object using uldReference.
 */
#[ORM\Entity]
class WaybillLineItem implements CollectionPresenceAware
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

    /**
     * Number of the line item.
     */
    #[ORM\Column(nullable: true)]
    private ?int $lineItemNumber = null;

    /**
     * References to piece groupings for rating.
     *
     * @var Collection<int, LineItemPackage>
     */
    #[ORM\ManyToMany(targetEntity: LineItemPackage::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_line_item_line_item_packages')]
    #[ORM\JoinColumn(name: 'waybill_line_item_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'line_item_package_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $lineItemPackages;

    /**
     * TACT Rate for rate description details.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $rateCharge = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: RateClassCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?RateClassCode $rateClassCode = null;

    /**
     * Rate Surcharge/Reduction - Basic Rate Class Code.
     */
    #[ORM\ManyToOne(targetEntity: BasicRateClassCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?BasicRateClassCode $rateClassCodeBasic = null;

    /**
     * Information about the total gross weight considered for a rate.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $rateGrossWeight = null;

    /**
     * Rate Surcharge/Reduction - Percentage of  red. / surcharge.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $ratePercentage = null;

    /**
     * Integer holding the total slac considered for a rate.
     */
    #[ORM\Column(nullable: true)]
    private ?int $rateSlac = null;

    /**
     * Information about the total volume considered for a rate.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $rateVolume = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?string $rcp = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?string $uldRateClassType = null;

    /**
     * Domain: WaybillLineItem.
     *
     * @var Collection<int, ULD>
     */
    #[ORM\ManyToMany(targetEntity: ULD::class)]
    #[ORM\JoinTable(name: 'waybill_line_item_uld_references')]
    #[ORM\JoinColumn(name: 'waybill_line_item_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'u_l_d_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $uldReferences;

    /**
     * Relational collections explicitly set to `[]`; a non-empty collection is never read from here.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $explicitlyEmptyCollections = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->lineItemPackages = new ArrayCollection();
        $this->uldReferences = new ArrayCollection();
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

    public function getLineItemNumber(): ?int
    {
        return $this->lineItemNumber;
    }

    public function setLineItemNumber(?int $lineItemNumber): static
    {
        $this->lineItemNumber = $lineItemNumber;

        return $this;
    }

    /**
     * @return Collection<int, LineItemPackage>
     */
    public function getLineItemPackages(): Collection
    {
        return $this->lineItemPackages;
    }

    public function addLineItemPackage(LineItemPackage $lineItemPackage): static
    {
        if (!$this->lineItemPackages->contains($lineItemPackage)) {
            $this->lineItemPackages->add($lineItemPackage);
        }

        return $this;
    }

    public function removeLineItemPackage(LineItemPackage $lineItemPackage): static
    {
        if ($this->lineItemPackages->removeElement($lineItemPackage) && $this->lineItemPackages->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('lineItemPackages');
        }

        return $this;
    }

    public function getRateCharge(): ?CurrencyValue
    {
        return $this->rateCharge;
    }

    public function setRateCharge(?CurrencyValue $rateCharge): static
    {
        $this->rateCharge = $rateCharge;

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

    public function getRateClassCodeBasic(): ?BasicRateClassCode
    {
        return $this->rateClassCodeBasic;
    }

    public function setRateClassCodeBasic(?BasicRateClassCode $rateClassCodeBasic): static
    {
        $this->rateClassCodeBasic = $rateClassCodeBasic;

        return $this;
    }

    public function getRateGrossWeight(): ?Value
    {
        return $this->rateGrossWeight;
    }

    public function setRateGrossWeight(?Value $rateGrossWeight): static
    {
        $this->rateGrossWeight = $rateGrossWeight;

        return $this;
    }

    public function getRatePercentage(): ?Value
    {
        return $this->ratePercentage;
    }

    public function setRatePercentage(?Value $ratePercentage): static
    {
        $this->ratePercentage = $ratePercentage;

        return $this;
    }

    public function getRateSlac(): ?int
    {
        return $this->rateSlac;
    }

    public function setRateSlac(?int $rateSlac): static
    {
        $this->rateSlac = $rateSlac;

        return $this;
    }

    public function getRateVolume(): ?Value
    {
        return $this->rateVolume;
    }

    public function setRateVolume(?Value $rateVolume): static
    {
        $this->rateVolume = $rateVolume;

        return $this;
    }

    public function getRcp(): ?string
    {
        return $this->rcp;
    }

    public function setRcp(?string $rcp): static
    {
        $this->rcp = $rcp;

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

    /**
     * @return Collection<int, ULD>
     */
    public function getUldReferences(): Collection
    {
        return $this->uldReferences;
    }

    public function addUldReference(ULD $uldReference): static
    {
        if (!$this->uldReferences->contains($uldReference)) {
            $this->uldReferences->add($uldReference);
        }

        return $this;
    }

    public function removeUldReference(ULD $uldReference): static
    {
        if ($this->uldReferences->removeElement($uldReference) && $this->uldReferences->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('uldReferences');
        }

        return $this;
    }

    public function isCollectionExplicitlyEmpty(string $propertyName): bool
    {
        return \in_array($propertyName, $this->explicitlyEmptyCollections ?? [], true);
    }

    public function markCollectionExplicitlyEmpty(string $propertyName): static
    {
        if (!$this->isCollectionExplicitlyEmpty($propertyName)) {
            $this->explicitlyEmptyCollections = [...($this->explicitlyEmptyCollections ?? []), $propertyName];
        }

        return $this;
    }

    public function clearCollectionExplicitlyEmpty(string $propertyName): static
    {
        $remaining = array_values(array_filter(
            $this->explicitlyEmptyCollections ?? [],
            static fn (string $name): bool => $name !== $propertyName,
        ));
        $this->explicitlyEmptyCollections = [] === $remaining ? null : $remaining;

        return $this;
    }
}
