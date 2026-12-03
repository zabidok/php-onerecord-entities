<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\BillingSettlement\BillingDetails;
use Zabidok\OneRecordEntities\Entity\CodeList\ChargeCode;
use Zabidok\OneRecordEntities\Entity\CodeList\PrepaidCollectIndicator;
use Zabidok\OneRecordEntities\Entity\CodeList\ServiceCode;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Embedded\AccountingNote;
use Zabidok\OneRecordEntities\Entity\Embedded\CurrencyValue;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherCharge;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\WaybillLineItem;
use Zabidok\OneRecordEntities\Entity\Service\Booking;
use Zabidok\OneRecordEntities\Generated\Enum\WaybillType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Waybill details
 */
#[ORM\Entity]
class Waybill extends LogisticsObject
{
    /**
     * @deprecated Indicates the details of accounting information. Free text e.g. PAYMENT BY CERTIFIED CHEQUE etc.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $accountingInformation = null;

    /**
     * Information about accounting notes (AWB box 10).
     *
     * @var Collection<int, AccountingNote>
     */
    #[ORM\ManyToMany(targetEntity: AccountingNote::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_accounting_notes')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'accounting_note_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $accountingNotes;

    /**
     * String holding the agent or freight forwarder reference of an AWB.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $agentReference = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $arrivalLocation = null;

    /**
     * Reference to the BillingDetails of the Waybill.
     */
    #[ORM\ManyToOne(targetEntity: BillingDetails::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BillingDetails $billingDetails = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: ChargeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ChargeCode $carrierChargeCode = null;

    /**
     * Date upon which the certification is made by the carrier.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $carrierDeclarationDate = null;

    /**
     * Location of individual or company involved in the movement of a consignment or Coded representation of a specific airport/city code.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $carrierDeclarationPlace = null;

    /**
     * Contains the authentication of the Carrier.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $carrierDeclarationSignature = null;

    /**
     * Name of consignor signatory.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $consignorDeclarationSignature = null;

    /**
     * Code indicating the origin of goods for Customs purposes (e.g. For goods in free circulation in the EU) List to be provided by local authorities.
     */
    #[ORM\Column(nullable: true)]
    private ?string $customsOriginCode = null;

    /**
     * The value of a shipment declared for carriage purposes.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $declaredValueForCarriage = null;

    /**
     * The value of a shipment declared for customs purposes.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $declaredValueForCustoms = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $departureLocation = null;

    /**
     * Charges levied at destination accruing to the last carrier, in destination currency.
     *
     * @var Collection<int, CurrencyValue>
     */
    #[ORM\ManyToMany(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_destination_charges')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'currency_value_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $destinationCharges;

    /**
     * Conversion rate applied.
     */
    #[ORM\Column(nullable: true)]
    private ?float $destinationCurrencyRate = null;

    /**
     * Refers to the Waybill(s) contained.
     *
     * @var Collection<int, Waybill>
     */
    #[ORM\ManyToMany(targetEntity: Waybill::class)]
    #[ORM\JoinTable(name: 'waybill_house_waybills')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'house_waybills_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $houseWaybills;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_involved_parties')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Reference to the master Waybill if it is contained in one.
     */
    #[ORM\ManyToOne(targetEntity: Waybill::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Waybill $masterWaybill = null;

    /**
     * The check is a Modular 7 validation on the AWB number, recorded as a boolean.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $modularCheckNumber = null;

    /**
     * Information about Other Charges applying to this Waybill.
     *
     * @var Collection<int, OtherCharge>
     */
    #[ORM\ManyToMany(targetEntity: OtherCharge::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_other_charges')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_charge_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherCharges;

    /**
     * Indicator whether the payment of Other Charges is to be made at origin (prepaid) or at destination (collect) as per bullet point 13 - data element 15a/15b from AWB.
     */
    #[ORM\ManyToOne(targetEntity: PrepaidCollectIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PrepaidCollectIndicator $otherChargesIndicator = null;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_other_identifiers')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Refers to the Booking.
     */
    #[ORM\ManyToOne(targetEntity: Booking::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Booking $referredBookingOption = null;

    /**
     * One letter service code as per bullet point 18.4 - data element 22Z from AWB.
     */
    #[ORM\ManyToOne(targetEntity: ServiceCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ServiceCode $serviceCode = null;

    /**
     * Reference to the Shipment.
     */
    #[ORM\ManyToOne(targetEntity: Shipment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Shipment $shipment = null;

    /**
     * The shipper or its Agent may enter the appropriate optional shipping.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shippingInfo = null;

    /**
     * Optional shipping reference number if any.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shippingRefNo = null;

    /**
     * Information about taxes.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $taxAmount = null;

    /**
     * Information about the valuation charge (AWB box 25A / 25B).
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $valuationCharge = null;

    /**
     * Information about rates applying to this Waybill handled as line item.
     *
     * @var Collection<int, WaybillLineItem>
     */
    #[ORM\ManyToMany(targetEntity: WaybillLineItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'waybill_waybill_line_items')]
    #[ORM\JoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'waybill_line_item_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $waybillLineItems;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Regex(pattern: '/^[A-Z0-9]+$/')]
    private ?string $waybillNumber = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(length: 3, nullable: true)]
    #[Assert\Length(max: 3)]
    private ?string $waybillPrefix = null;

    /**
     * Type of the Waybill: House, Direct or Master.
     */
    #[ORM\Column(enumType: WaybillType::class, nullable: true)]
    private ?WaybillType $waybillType = null;

    /**
     * Indicator whether the payment for the Weight/Valuation is to be made at origin (prepaid) or at destination (collect) as per bullet point 13 - data element 14a/14b from AWB.
     */
    #[ORM\ManyToOne(targetEntity: PrepaidCollectIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PrepaidCollectIndicator $weightValuationIndicator = null;

    public function __construct()
    {
        parent::__construct();
        $this->accountingNotes = new ArrayCollection();
        $this->destinationCharges = new ArrayCollection();
        $this->houseWaybills = new ArrayCollection();
        $this->involvedParties = new ArrayCollection();
        $this->otherCharges = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
        $this->waybillLineItems = new ArrayCollection();
    }

    #[\Deprecated]
    public function getAccountingInformation(): ?string
    {
        return $this->accountingInformation;
    }

    #[\Deprecated]
    public function setAccountingInformation(?string $accountingInformation): static
    {
        $this->accountingInformation = $accountingInformation;

        return $this;
    }

    /**
     * @return Collection<int, AccountingNote>
     */
    public function getAccountingNotes(): Collection
    {
        return $this->accountingNotes;
    }

    public function addAccountingNote(AccountingNote $accountingNote): static
    {
        if (!$this->accountingNotes->contains($accountingNote)) {
            $this->accountingNotes->add($accountingNote);
        }

        return $this;
    }

    public function removeAccountingNote(AccountingNote $accountingNote): static
    {
        if ($this->accountingNotes->removeElement($accountingNote) && $this->accountingNotes->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('accountingNotes');
        }

        return $this;
    }

    public function getAgentReference(): ?string
    {
        return $this->agentReference;
    }

    public function setAgentReference(?string $agentReference): static
    {
        $this->agentReference = $agentReference;

        return $this;
    }

    public function getArrivalLocation(): ?Location
    {
        return $this->arrivalLocation;
    }

    public function setArrivalLocation(?Location $arrivalLocation): static
    {
        $this->arrivalLocation = $arrivalLocation;

        return $this;
    }

    public function getBillingDetails(): ?BillingDetails
    {
        return $this->billingDetails;
    }

    public function setBillingDetails(?BillingDetails $billingDetails): static
    {
        $this->billingDetails = $billingDetails;

        return $this;
    }

    public function getCarrierChargeCode(): ?ChargeCode
    {
        return $this->carrierChargeCode;
    }

    public function setCarrierChargeCode(?ChargeCode $carrierChargeCode): static
    {
        $this->carrierChargeCode = $carrierChargeCode;

        return $this;
    }

    public function getCarrierDeclarationDate(): ?\DateTimeImmutable
    {
        return $this->carrierDeclarationDate;
    }

    public function setCarrierDeclarationDate(?\DateTimeImmutable $carrierDeclarationDate): static
    {
        $this->carrierDeclarationDate = $carrierDeclarationDate;

        return $this;
    }

    public function getCarrierDeclarationPlace(): ?Location
    {
        return $this->carrierDeclarationPlace;
    }

    public function setCarrierDeclarationPlace(?Location $carrierDeclarationPlace): static
    {
        $this->carrierDeclarationPlace = $carrierDeclarationPlace;

        return $this;
    }

    public function getCarrierDeclarationSignature(): ?string
    {
        return $this->carrierDeclarationSignature;
    }

    public function setCarrierDeclarationSignature(?string $carrierDeclarationSignature): static
    {
        $this->carrierDeclarationSignature = $carrierDeclarationSignature;

        return $this;
    }

    public function getConsignorDeclarationSignature(): ?string
    {
        return $this->consignorDeclarationSignature;
    }

    public function setConsignorDeclarationSignature(?string $consignorDeclarationSignature): static
    {
        $this->consignorDeclarationSignature = $consignorDeclarationSignature;

        return $this;
    }

    public function getCustomsOriginCode(): ?string
    {
        return $this->customsOriginCode;
    }

    public function setCustomsOriginCode(?string $customsOriginCode): static
    {
        $this->customsOriginCode = $customsOriginCode;

        return $this;
    }

    public function getDeclaredValueForCarriage(): ?CurrencyValue
    {
        return $this->declaredValueForCarriage;
    }

    public function setDeclaredValueForCarriage(?CurrencyValue $declaredValueForCarriage): static
    {
        $this->declaredValueForCarriage = $declaredValueForCarriage;

        return $this;
    }

    public function getDeclaredValueForCustoms(): ?CurrencyValue
    {
        return $this->declaredValueForCustoms;
    }

    public function setDeclaredValueForCustoms(?CurrencyValue $declaredValueForCustoms): static
    {
        $this->declaredValueForCustoms = $declaredValueForCustoms;

        return $this;
    }

    public function getDepartureLocation(): ?Location
    {
        return $this->departureLocation;
    }

    public function setDepartureLocation(?Location $departureLocation): static
    {
        $this->departureLocation = $departureLocation;

        return $this;
    }

    /**
     * @return Collection<int, CurrencyValue>
     */
    public function getDestinationCharges(): Collection
    {
        return $this->destinationCharges;
    }

    public function addDestinationCharge(CurrencyValue $destinationCharge): static
    {
        if (!$this->destinationCharges->contains($destinationCharge)) {
            $this->destinationCharges->add($destinationCharge);
        }

        return $this;
    }

    public function removeDestinationCharge(CurrencyValue $destinationCharge): static
    {
        if ($this->destinationCharges->removeElement($destinationCharge) && $this->destinationCharges->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('destinationCharges');
        }

        return $this;
    }

    public function getDestinationCurrencyRate(): ?float
    {
        return $this->destinationCurrencyRate;
    }

    public function setDestinationCurrencyRate(?float $destinationCurrencyRate): static
    {
        $this->destinationCurrencyRate = $destinationCurrencyRate;

        return $this;
    }

    /**
     * @return Collection<int, Waybill>
     */
    public function getHouseWaybills(): Collection
    {
        return $this->houseWaybills;
    }

    public function addHouseWaybill(Waybill $houseWaybill): static
    {
        if (!$this->houseWaybills->contains($houseWaybill)) {
            $this->houseWaybills->add($houseWaybill);
        }

        return $this;
    }

    public function removeHouseWaybill(Waybill $houseWaybill): static
    {
        if ($this->houseWaybills->removeElement($houseWaybill) && $this->houseWaybills->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('houseWaybills');
        }

        return $this;
    }

    /**
     * @return Collection<int, Party>
     */
    public function getInvolvedParties(): Collection
    {
        return $this->involvedParties;
    }

    public function addInvolvedParty(Party $involvedParty): static
    {
        if (!$this->involvedParties->contains($involvedParty)) {
            $this->involvedParties->add($involvedParty);
        }

        return $this;
    }

    public function removeInvolvedParty(Party $involvedParty): static
    {
        if ($this->involvedParties->removeElement($involvedParty) && $this->involvedParties->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('involvedParties');
        }

        return $this;
    }

    public function getMasterWaybill(): ?Waybill
    {
        return $this->masterWaybill;
    }

    public function setMasterWaybill(?Waybill $masterWaybill): static
    {
        $this->masterWaybill = $masterWaybill;

        return $this;
    }

    public function isModularCheckNumber(): ?bool
    {
        return $this->modularCheckNumber;
    }

    public function setModularCheckNumber(?bool $modularCheckNumber): static
    {
        $this->modularCheckNumber = $modularCheckNumber;

        return $this;
    }

    /**
     * @return Collection<int, OtherCharge>
     */
    public function getOtherCharges(): Collection
    {
        return $this->otherCharges;
    }

    public function addOtherCharge(OtherCharge $otherCharge): static
    {
        if (!$this->otherCharges->contains($otherCharge)) {
            $this->otherCharges->add($otherCharge);
        }

        return $this;
    }

    public function removeOtherCharge(OtherCharge $otherCharge): static
    {
        if ($this->otherCharges->removeElement($otherCharge) && $this->otherCharges->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('otherCharges');
        }

        return $this;
    }

    public function getOtherChargesIndicator(): ?PrepaidCollectIndicator
    {
        return $this->otherChargesIndicator;
    }

    public function setOtherChargesIndicator(?PrepaidCollectIndicator $otherChargesIndicator): static
    {
        $this->otherChargesIndicator = $otherChargesIndicator;

        return $this;
    }

    /**
     * @return Collection<int, OtherIdentifier>
     */
    public function getOtherIdentifiers(): Collection
    {
        return $this->otherIdentifiers;
    }

    public function addOtherIdentifier(OtherIdentifier $otherIdentifier): static
    {
        if (!$this->otherIdentifiers->contains($otherIdentifier)) {
            $this->otherIdentifiers->add($otherIdentifier);
        }

        return $this;
    }

    public function removeOtherIdentifier(OtherIdentifier $otherIdentifier): static
    {
        if ($this->otherIdentifiers->removeElement($otherIdentifier) && $this->otherIdentifiers->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('otherIdentifiers');
        }

        return $this;
    }

    public function getReferredBookingOption(): ?Booking
    {
        return $this->referredBookingOption;
    }

    public function setReferredBookingOption(?Booking $referredBookingOption): static
    {
        $this->referredBookingOption = $referredBookingOption;

        return $this;
    }

    public function getServiceCode(): ?ServiceCode
    {
        return $this->serviceCode;
    }

    public function setServiceCode(?ServiceCode $serviceCode): static
    {
        $this->serviceCode = $serviceCode;

        return $this;
    }

    public function getShipment(): ?Shipment
    {
        return $this->shipment;
    }

    public function setShipment(?Shipment $shipment): static
    {
        $this->shipment = $shipment;

        return $this;
    }

    public function getShippingInfo(): ?string
    {
        return $this->shippingInfo;
    }

    public function setShippingInfo(?string $shippingInfo): static
    {
        $this->shippingInfo = $shippingInfo;

        return $this;
    }

    public function getShippingRefNo(): ?string
    {
        return $this->shippingRefNo;
    }

    public function setShippingRefNo(?string $shippingRefNo): static
    {
        $this->shippingRefNo = $shippingRefNo;

        return $this;
    }

    public function getTaxAmount(): ?CurrencyValue
    {
        return $this->taxAmount;
    }

    public function setTaxAmount(?CurrencyValue $taxAmount): static
    {
        $this->taxAmount = $taxAmount;

        return $this;
    }

    public function getValuationCharge(): ?CurrencyValue
    {
        return $this->valuationCharge;
    }

    public function setValuationCharge(?CurrencyValue $valuationCharge): static
    {
        $this->valuationCharge = $valuationCharge;

        return $this;
    }

    /**
     * @return Collection<int, WaybillLineItem>
     */
    public function getWaybillLineItems(): Collection
    {
        return $this->waybillLineItems;
    }

    public function addWaybillLineItem(WaybillLineItem $waybillLineItem): static
    {
        if (!$this->waybillLineItems->contains($waybillLineItem)) {
            $this->waybillLineItems->add($waybillLineItem);
        }

        return $this;
    }

    public function removeWaybillLineItem(WaybillLineItem $waybillLineItem): static
    {
        if ($this->waybillLineItems->removeElement($waybillLineItem) && $this->waybillLineItems->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('waybillLineItems');
        }

        return $this;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->waybillNumber;
    }

    public function setWaybillNumber(?string $waybillNumber): static
    {
        $this->waybillNumber = $waybillNumber;

        return $this;
    }

    public function getWaybillPrefix(): ?string
    {
        return $this->waybillPrefix;
    }

    public function setWaybillPrefix(?string $waybillPrefix): static
    {
        $this->waybillPrefix = $waybillPrefix;

        return $this;
    }

    public function getWaybillType(): ?WaybillType
    {
        return $this->waybillType;
    }

    public function setWaybillType(?WaybillType $waybillType): static
    {
        $this->waybillType = $waybillType;

        return $this;
    }

    public function getWeightValuationIndicator(): ?PrepaidCollectIndicator
    {
        return $this->weightValuationIndicator;
    }

    public function setWeightValuationIndicator(?PrepaidCollectIndicator $weightValuationIndicator): static
    {
        $this->weightValuationIndicator = $weightValuationIndicator;

        return $this;
    }
}
