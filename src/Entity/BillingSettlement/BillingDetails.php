<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\BillingSettlement;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\AWBUseIndicator;
use Zabidok\OneRecordEntities\Entity\Core\Waybill;
use Zabidok\OneRecordEntities\Entity\Embedded\Adjustments;
use Zabidok\OneRecordEntities\Entity\Embedded\CurrencyValue;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * In the context of CASS2. process, BillingDetails object is used to integrate specific Billing and Settlement data requirements
 */
#[ORM\Entity]
class BillingDetails extends LogisticsObject
{
    /**
     * Information about Adjustments performed on the BillingDetails.
     *
     * @var Collection<int, Adjustments>
     */
    #[ORM\ManyToMany(targetEntity: Adjustments::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'billing_details_adjustments')]
    #[ORM\JoinColumn(name: 'billing_details_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'adjustments_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $adjustments;

    /**
     * The Date AWB Acceptance should be the same as the Date AWB Delivery. (beginning of the process).
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $awbAcceptanceDate = null;

    /**
     * The Date AWB Delivery is also used as the AWB Execution date which will determine which billing period it will be processed and billed in.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $awbDeliveryDate = null;

    /**
     * The AWB execution date determines which billing period the document will be processed and billed in.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $awbExecutionDate = null;

    /**
     * It must either contain the values of R for Revenue AWB, V for Void AWB or S for Service AWB.
     */
    #[ORM\ManyToOne(targetEntity: AWBUseIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?AWBUseIndicator $awbUseIndicator = null;

    /**
     * The commission amount in favour of the Cargo Agent/Associate, applicable for the shipment concerned.
     */
    #[ORM\Column(nullable: true)]
    private ?float $commission = null;

    /**
     * Indicates if commission is applied. Boolean.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $commissionIndicator = null;

    /**
     * The commission percentage in favour of the Cargo Agent/Associate, applicable for the shipment concerned.
     */
    #[ORM\Column(nullable: true)]
    private ?float $commissionPercentage = null;

    /**
     * Reference to the Waybill.
     */
    #[ORM\ManyToOne(targetEntity: Waybill::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Waybill $detailedWaybill = null;

    /**
     * This is used as a discount to the “official” transportation charge on AWB to arrive at actual selling price.
     */
    #[ORM\Column(nullable: true)]
    private ?float $discount = null;

    /**
     * The Rate at which the Air Waybill Amount has been multiplied to arrive at the amount of settlement.
     */
    #[ORM\Column(nullable: true)]
    private ?float $exchangeRate = null;

    /**
     * Number of corrections to CASS records.
     */
    #[ORM\Column(nullable: true)]
    private ?int $nbCorrections = null;

    /**
     * Tax due Agent (VAT/GST on Commission). Total VAT/TAX amount payable by airline to agent.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $taxDueAgent = null;

    /**
     * Tax due Airline (as per AWB, or VAT/GST as per invoice). Total VAT/TAX amount payable by agent to airline.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $taxDueAirline = null;

    /**
     * Indicate if subject to VAT (boolean).
     */
    #[ORM\Column(nullable: true)]
    private ?bool $vatIndicator = null;

    public function __construct()
    {
        parent::__construct();
        $this->adjustments = new ArrayCollection();
    }

    /**
     * @return Collection<int, Adjustments>
     */
    public function getAdjustments(): Collection
    {
        return $this->adjustments;
    }

    public function addAdjustment(Adjustments $adjustment): static
    {
        if (!$this->adjustments->contains($adjustment)) {
            $this->adjustments->add($adjustment);
        }

        return $this;
    }

    public function removeAdjustment(Adjustments $adjustment): static
    {
        if ($this->adjustments->removeElement($adjustment) && $this->adjustments->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('adjustments');
        }

        return $this;
    }

    public function getAwbAcceptanceDate(): ?\DateTimeImmutable
    {
        return $this->awbAcceptanceDate;
    }

    public function setAwbAcceptanceDate(?\DateTimeImmutable $awbAcceptanceDate): static
    {
        $this->awbAcceptanceDate = $awbAcceptanceDate;

        return $this;
    }

    public function getAwbDeliveryDate(): ?\DateTimeImmutable
    {
        return $this->awbDeliveryDate;
    }

    public function setAwbDeliveryDate(?\DateTimeImmutable $awbDeliveryDate): static
    {
        $this->awbDeliveryDate = $awbDeliveryDate;

        return $this;
    }

    public function getAwbExecutionDate(): ?\DateTimeImmutable
    {
        return $this->awbExecutionDate;
    }

    public function setAwbExecutionDate(?\DateTimeImmutable $awbExecutionDate): static
    {
        $this->awbExecutionDate = $awbExecutionDate;

        return $this;
    }

    public function getAwbUseIndicator(): ?AWBUseIndicator
    {
        return $this->awbUseIndicator;
    }

    public function setAwbUseIndicator(?AWBUseIndicator $awbUseIndicator): static
    {
        $this->awbUseIndicator = $awbUseIndicator;

        return $this;
    }

    public function getCommission(): ?float
    {
        return $this->commission;
    }

    public function setCommission(?float $commission): static
    {
        $this->commission = $commission;

        return $this;
    }

    public function isCommissionIndicator(): ?bool
    {
        return $this->commissionIndicator;
    }

    public function setCommissionIndicator(?bool $commissionIndicator): static
    {
        $this->commissionIndicator = $commissionIndicator;

        return $this;
    }

    public function getCommissionPercentage(): ?float
    {
        return $this->commissionPercentage;
    }

    public function setCommissionPercentage(?float $commissionPercentage): static
    {
        $this->commissionPercentage = $commissionPercentage;

        return $this;
    }

    public function getDetailedWaybill(): ?Waybill
    {
        return $this->detailedWaybill;
    }

    public function setDetailedWaybill(?Waybill $detailedWaybill): static
    {
        $this->detailedWaybill = $detailedWaybill;

        return $this;
    }

    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    public function setDiscount(?float $discount): static
    {
        $this->discount = $discount;

        return $this;
    }

    public function getExchangeRate(): ?float
    {
        return $this->exchangeRate;
    }

    public function setExchangeRate(?float $exchangeRate): static
    {
        $this->exchangeRate = $exchangeRate;

        return $this;
    }

    public function getNbCorrections(): ?int
    {
        return $this->nbCorrections;
    }

    public function setNbCorrections(?int $nbCorrections): static
    {
        $this->nbCorrections = $nbCorrections;

        return $this;
    }

    public function getTaxDueAgent(): ?CurrencyValue
    {
        return $this->taxDueAgent;
    }

    public function setTaxDueAgent(?CurrencyValue $taxDueAgent): static
    {
        $this->taxDueAgent = $taxDueAgent;

        return $this;
    }

    public function getTaxDueAirline(): ?CurrencyValue
    {
        return $this->taxDueAirline;
    }

    public function setTaxDueAirline(?CurrencyValue $taxDueAirline): static
    {
        $this->taxDueAirline = $taxDueAirline;

        return $this;
    }

    public function isVatIndicator(): ?bool
    {
        return $this->vatIndicator;
    }

    public function setVatIndicator(?bool $vatIndicator): static
    {
        $this->vatIndicator = $vatIndicator;

        return $this;
    }
}
