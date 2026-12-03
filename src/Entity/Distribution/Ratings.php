<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\ChargeIdentifier;
use Zabidok\OneRecordEntities\Entity\CodeList\EntitlementCode;
use Zabidok\OneRecordEntities\Entity\CodeList\OtherChargeCode;
use Zabidok\OneRecordEntities\Entity\CodeList\PrepaidCollectIndicator;
use Zabidok\OneRecordEntities\Entity\Embedded\Ranges;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Ratings details
 */
#[ORM\Entity]
class Ratings extends LogisticsObject
{
    /**
     * Billing charge identifiers to be used for CASS. Refer to CargoXML Code List 1.33.
     */
    #[ORM\ManyToOne(targetEntity: ChargeIdentifier::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ChargeIdentifier $billingChargeIdentifier = null;

    /**
     * Description of the charge e.g. Airfreight, fuel, etc.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $chargeDescription = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: PrepaidCollectIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PrepaidCollectIndicator $chargePaymentType = null;

    /**
     * Charge type related to amount total as per bullet points 2/21 - data elements 24A - 3B  from AWB.
     */
    #[ORM\ManyToOne(targetEntity: ChargeIdentifier::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ChargeIdentifier $chargeType = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: EntitlementCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?EntitlementCode $entitlement = null;

    /**
     * Reference to the Prices based on this Ratings.
     *
     * @var Collection<int, Price>
     */
    #[ORM\ManyToMany(targetEntity: Price::class)]
    #[ORM\JoinTable(name: 'ratings_for_prices')]
    #[ORM\JoinColumn(name: 'ratings_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'price_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $forPrices;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: OtherChargeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?OtherChargeCode $otherChargeCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $priceReferenceId = null;

    /**
     * Specification of the price e.g. Street, Group, Spot, etc.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $priceSpecification = null;

    /**
     * Quantity for the charge if applicable.
     */
    #[ORM\Column(nullable: true)]
    private ?float $quantity = null;

    /**
     * Reference to the ranges.
     *
     * @var Collection<int, Ranges>
     */
    #[ORM\ManyToMany(targetEntity: Ranges::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'ratings_ranges')]
    #[ORM\JoinColumn(name: 'ratings_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'ranges_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $ranges;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?string $rcp = null;

    /**
     * Subtotal of the charge.
     */
    #[ORM\Column(nullable: true)]
    private ?float $subTotal = null;

    public function __construct()
    {
        parent::__construct();
        $this->forPrices = new ArrayCollection();
        $this->ranges = new ArrayCollection();
    }

    public function getBillingChargeIdentifier(): ?ChargeIdentifier
    {
        return $this->billingChargeIdentifier;
    }

    public function setBillingChargeIdentifier(?ChargeIdentifier $billingChargeIdentifier): static
    {
        $this->billingChargeIdentifier = $billingChargeIdentifier;

        return $this;
    }

    public function getChargeDescription(): ?string
    {
        return $this->chargeDescription;
    }

    public function setChargeDescription(?string $chargeDescription): static
    {
        $this->chargeDescription = $chargeDescription;

        return $this;
    }

    public function getChargePaymentType(): ?PrepaidCollectIndicator
    {
        return $this->chargePaymentType;
    }

    public function setChargePaymentType(?PrepaidCollectIndicator $chargePaymentType): static
    {
        $this->chargePaymentType = $chargePaymentType;

        return $this;
    }

    public function getChargeType(): ?ChargeIdentifier
    {
        return $this->chargeType;
    }

    public function setChargeType(?ChargeIdentifier $chargeType): static
    {
        $this->chargeType = $chargeType;

        return $this;
    }

    public function getEntitlement(): ?EntitlementCode
    {
        return $this->entitlement;
    }

    public function setEntitlement(?EntitlementCode $entitlement): static
    {
        $this->entitlement = $entitlement;

        return $this;
    }

    /**
     * @return Collection<int, Price>
     */
    public function getForPrices(): Collection
    {
        return $this->forPrices;
    }

    public function addForPrice(Price $forPrice): static
    {
        if (!$this->forPrices->contains($forPrice)) {
            $this->forPrices->add($forPrice);
        }

        return $this;
    }

    public function removeForPrice(Price $forPrice): static
    {
        if ($this->forPrices->removeElement($forPrice) && $this->forPrices->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('forPrices');
        }

        return $this;
    }

    public function getOtherChargeCode(): ?OtherChargeCode
    {
        return $this->otherChargeCode;
    }

    public function setOtherChargeCode(?OtherChargeCode $otherChargeCode): static
    {
        $this->otherChargeCode = $otherChargeCode;

        return $this;
    }

    public function getPriceReferenceId(): ?string
    {
        return $this->priceReferenceId;
    }

    public function setPriceReferenceId(?string $priceReferenceId): static
    {
        $this->priceReferenceId = $priceReferenceId;

        return $this;
    }

    public function getPriceSpecification(): ?string
    {
        return $this->priceSpecification;
    }

    public function setPriceSpecification(?string $priceSpecification): static
    {
        $this->priceSpecification = $priceSpecification;

        return $this;
    }

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(?float $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * @return Collection<int, Ranges>
     */
    public function getRanges(): Collection
    {
        return $this->ranges;
    }

    public function addRange(Ranges $range): static
    {
        if (!$this->ranges->contains($range)) {
            $this->ranges->add($range);
        }

        return $this;
    }

    public function removeRange(Ranges $range): static
    {
        if ($this->ranges->removeElement($range) && $this->ranges->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('ranges');
        }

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

    public function getSubTotal(): ?float
    {
        return $this->subTotal;
    }

    public function setSubTotal(?float $subTotal): static
    {
        $this->subTotal = $subTotal;

        return $this;
    }
}
