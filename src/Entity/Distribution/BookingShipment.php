<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\CommodityCode;
use Zabidok\OneRecordEntities\Entity\CodeList\DensityGroupCode;
use Zabidok\OneRecordEntities\Entity\CodeList\SpecialHandlingCode;
use Zabidok\OneRecordEntities\Entity\Core\CustomsInformation;
use Zabidok\OneRecordEntities\Entity\Embedded\Dimensions;
use Zabidok\OneRecordEntities\Entity\Embedded\PieceGroup;
use Zabidok\OneRecordEntities\Entity\Embedded\TemperatureInstructions;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Simplified shipment object that is to be used only for the distribution scope where only a subset of data is known priori to operational phase.
 */
#[ORM\Entity]
class BookingShipment extends LogisticsObject
{
    /**
     * Chargeable weight.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $chargeableWeight = null;

    /**
     * Indication if the shipment is a consolidation.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $consolidationIndicator = null;

    /**
     * Customs details.
     *
     * @var Collection<int, CustomsInformation>
     */
    #[ORM\ManyToMany(targetEntity: CustomsInformation::class)]
    #[ORM\JoinTable(name: 'booking_shipment_customs_information')]
    #[ORM\JoinColumn(name: 'booking_shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'customs_information_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $customsInformation;

    /**
     * Density Group Code as defined in cXML code list 2.
     */
    #[ORM\ManyToOne(targetEntity: DensityGroupCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?DensityGroupCode $densityGroupCode = null;

    /**
     * Expected commodity of the shipment as per Commodity Code list. Either this or expected HS code required.
     */
    #[ORM\ManyToOne(targetEntity: CommodityCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?CommodityCode $expectedCommodity = null;

    /**
     * Expected commodity of the shipment as per HS code (at least 6 digits). Either this or expectedCommodityCode required.
     */
    #[ORM\Column(nullable: true)]
    private ?string $expectedHScode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: BookingOptionRequest::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingOptionRequest $forBookingOptionRequest = null;

    /**
     * Reference to the Piece groups of the shipment.
     *
     * @var Collection<int, PieceGroup>
     */
    #[ORM\ManyToMany(targetEntity: PieceGroup::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_shipment_piece_groups')]
    #[ORM\JoinColumn(name: 'booking_shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_group_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $pieceGroups;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, SpecialHandlingCode>
     */
    #[ORM\ManyToMany(targetEntity: SpecialHandlingCode::class)]
    #[ORM\JoinTable(name: 'booking_shipment_special_handling_codes')]
    #[ORM\JoinColumn(name: 'booking_shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'special_handling_code_code', referencedColumnName: 'code', onDelete: 'CASCADE')]
    private Collection $specialHandlingCodes;

    /**
     * Special service requests.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $specialServiceRequests = null;

    /**
     * Temperature instructions if a specific range.
     */
    #[ORM\ManyToOne(targetEntity: TemperatureInstructions::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?TemperatureInstructions $temperatureInstructions = null;

    /**
     * Domain owl:Thing.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $textualHandlingInstructions = null;

    /**
     * @deprecated Dimensions of the whole shipment
     */
    #[ORM\ManyToOne(targetEntity: Dimensions::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Dimensions $totalDimensions = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $totalGrossWeight = null;

    public function __construct()
    {
        parent::__construct();
        $this->customsInformation = new ArrayCollection();
        $this->pieceGroups = new ArrayCollection();
        $this->specialHandlingCodes = new ArrayCollection();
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

    public function isConsolidationIndicator(): ?bool
    {
        return $this->consolidationIndicator;
    }

    public function setConsolidationIndicator(?bool $consolidationIndicator): static
    {
        $this->consolidationIndicator = $consolidationIndicator;

        return $this;
    }

    /**
     * @return Collection<int, CustomsInformation>
     */
    public function getCustomsInformation(): Collection
    {
        return $this->customsInformation;
    }

    public function addCustomsInformation(CustomsInformation $customsInformation): static
    {
        if (!$this->customsInformation->contains($customsInformation)) {
            $this->customsInformation->add($customsInformation);
        }

        return $this;
    }

    public function removeCustomsInformation(CustomsInformation $customsInformation): static
    {
        if ($this->customsInformation->removeElement($customsInformation) && $this->customsInformation->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('customsInformation');
        }

        return $this;
    }

    public function getDensityGroupCode(): ?DensityGroupCode
    {
        return $this->densityGroupCode;
    }

    public function setDensityGroupCode(?DensityGroupCode $densityGroupCode): static
    {
        $this->densityGroupCode = $densityGroupCode;

        return $this;
    }

    public function getExpectedCommodity(): ?CommodityCode
    {
        return $this->expectedCommodity;
    }

    public function setExpectedCommodity(?CommodityCode $expectedCommodity): static
    {
        $this->expectedCommodity = $expectedCommodity;

        return $this;
    }

    public function getExpectedHScode(): ?string
    {
        return $this->expectedHScode;
    }

    public function setExpectedHScode(?string $expectedHScode): static
    {
        $this->expectedHScode = $expectedHScode;

        return $this;
    }

    public function getForBookingOptionRequest(): ?BookingOptionRequest
    {
        return $this->forBookingOptionRequest;
    }

    public function setForBookingOptionRequest(?BookingOptionRequest $forBookingOptionRequest): static
    {
        $this->forBookingOptionRequest = $forBookingOptionRequest;

        return $this;
    }

    /**
     * @return Collection<int, PieceGroup>
     */
    public function getPieceGroups(): Collection
    {
        return $this->pieceGroups;
    }

    public function addPieceGroup(PieceGroup $pieceGroup): static
    {
        if (!$this->pieceGroups->contains($pieceGroup)) {
            $this->pieceGroups->add($pieceGroup);
        }

        return $this;
    }

    public function removePieceGroup(PieceGroup $pieceGroup): static
    {
        if ($this->pieceGroups->removeElement($pieceGroup) && $this->pieceGroups->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('pieceGroups');
        }

        return $this;
    }

    /**
     * @return Collection<int, SpecialHandlingCode>
     */
    public function getSpecialHandlingCodes(): Collection
    {
        return $this->specialHandlingCodes;
    }

    public function addSpecialHandlingCode(SpecialHandlingCode $specialHandlingCode): static
    {
        if (!$this->specialHandlingCodes->contains($specialHandlingCode)) {
            $this->specialHandlingCodes->add($specialHandlingCode);
        }

        return $this;
    }

    public function removeSpecialHandlingCode(SpecialHandlingCode $specialHandlingCode): static
    {
        if ($this->specialHandlingCodes->removeElement($specialHandlingCode) && $this->specialHandlingCodes->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('specialHandlingCodes');
        }

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getSpecialServiceRequests(): ?array
    {
        return $this->specialServiceRequests;
    }

    /**
     * @param list<string>|null $specialServiceRequests
     */
    public function setSpecialServiceRequests(?array $specialServiceRequests): static
    {
        $this->specialServiceRequests = $specialServiceRequests;

        return $this;
    }

    public function getTemperatureInstructions(): ?TemperatureInstructions
    {
        return $this->temperatureInstructions;
    }

    public function setTemperatureInstructions(?TemperatureInstructions $temperatureInstructions): static
    {
        $this->temperatureInstructions = $temperatureInstructions;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getTextualHandlingInstructions(): ?array
    {
        return $this->textualHandlingInstructions;
    }

    /**
     * @param list<string>|null $textualHandlingInstructions
     */
    public function setTextualHandlingInstructions(?array $textualHandlingInstructions): static
    {
        $this->textualHandlingInstructions = $textualHandlingInstructions;

        return $this;
    }

    #[\Deprecated]
    public function getTotalDimensions(): ?Dimensions
    {
        return $this->totalDimensions;
    }

    #[\Deprecated]
    public function setTotalDimensions(?Dimensions $totalDimensions): static
    {
        $this->totalDimensions = $totalDimensions;

        return $this;
    }

    public function getTotalGrossWeight(): ?Value
    {
        return $this->totalGrossWeight;
    }

    public function setTotalGrossWeight(?Value $totalGrossWeight): static
    {
        $this->totalGrossWeight = $totalGrossWeight;

        return $this;
    }
}
