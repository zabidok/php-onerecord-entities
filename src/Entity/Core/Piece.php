<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\PackageMarkCode;
use Zabidok\OneRecordEntities\Entity\CodeList\SpecialHandlingCode;
use Zabidok\OneRecordEntities\Entity\Embedded\Dimensions;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\TemperatureInstructions;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Zabidok\OneRecordEntities\Generated\Enum\LoadType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Individual piece or virtual grouping of pieces
 */
#[ORM\Entity]
class Piece extends PhysicalLogisticsObject
{
    /**
     * Coload indicator for the pieces (boolean).
     */
    #[ORM\Column(nullable: true)]
    private ?bool $coload = null;

    /**
     * Reference to the item(s) contained in the piece.
     *
     * @var Collection<int, Item>
     */
    #[ORM\ManyToMany(targetEntity: Item::class)]
    #[ORM\JoinTable(name: 'piece_contained_items')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'item_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $containedItems;

    /**
     * Details of contained piece(s).
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'piece_contained_pieces')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contained_pieces_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $containedPieces;

    /**
     * Goods production country, mandatory when there are no Items. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $contentProductionCountry = null;

    /**
     * Reference to the Products describing the content of the Piece, mandatory if no data on Item level is used.
     *
     * @var Collection<int, Product>
     */
    #[ORM\ManyToMany(targetEntity: Product::class)]
    #[ORM\JoinTable(name: 'piece_content_products')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contentProducts;

    /**
     * Customs details.
     *
     * @var Collection<int, CustomsInformation>
     */
    #[ORM\ManyToMany(targetEntity: CustomsInformation::class)]
    #[ORM\JoinTable(name: 'piece_customs_information')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'customs_information_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $customsInformation;

    /**
     * Dimensions details.
     */
    #[ORM\ManyToOne(targetEntity: Dimensions::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Dimensions $dimensions = null;

    /**
     * Text holding an ULD Type Code if the Piece fulfills it before UnitComposition.
     */
    #[ORM\Column(nullable: true)]
    private ?string $fulfillsUldTypeCode = null;

    /**
     * Description of goods, for the BookingShipment the commodity list defined by Modernizing Cargo Distribution MCD working group can be used as a referential.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $goodsDescription = null;

    /**
     * Weight details.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $grossWeight = null;

    /**
     * Reference to the Piece this Item or Piece is contained in.
     */
    #[ORM\ManyToOne(targetEntity: Piece::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Piece $inPiece = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'piece_involved_parties')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(enumType: LoadType::class, nullable: true)]
    private ?LoadType $loadType = null;

    /**
     * When no value is declared for Carriage, this field may be completed with the value TRUE otherwise FALSE.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $nvdForCarriage = null;

    /**
     * When no value is declared for Customs, this field may be completed with the value TRUE otherwise FALSE.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $nvdForCustoms = null;

    /**
     * Reference to the Shipment the Piece is assigned to.
     *
     * @var Collection<int, Shipment>
     */
    #[ORM\ManyToMany(targetEntity: Shipment::class)]
    #[ORM\JoinTable(name: 'piece_of_shipment')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $ofShipment;

    /**
     * Reference identifying how the package is marked. Field is hardcode to "SSCC-18", "UPC" or "Other".
     */
    #[ORM\ManyToOne(targetEntity: PackageMarkCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PackageMarkCode $packageMarkCoded = null;

    /**
     * SSCC-18 code for the value of the package mark, company or bar code, free text, pallet code, etc.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $packagedeIdentifier = null;

    /**
     * Packaging details.
     */
    #[ORM\ManyToOne(targetEntity: PackagingType::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?PackagingType $packagingType = null;

    /**
     * Security details of the piece.
     *
     * @var Collection<int, SecurityDeclaration>
     */
    #[ORM\ManyToMany(targetEntity: SecurityDeclaration::class)]
    #[ORM\JoinTable(name: 'piece_security_declarations')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $securityDeclarations;

    /**
     * Shipping marks.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $shippingMarks = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?int $slac = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, SpecialHandlingCode>
     */
    #[ORM\ManyToMany(targetEntity: SpecialHandlingCode::class)]
    #[ORM\JoinTable(name: 'piece_special_handling_codes')]
    #[ORM\JoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'special_handling_code_code', referencedColumnName: 'code', onDelete: 'CASCADE')]
    private Collection $specialHandlingCodes;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $stackable = null;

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
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $turnable = null;

    /**
     * Unique Piece Identifier (UPID) of the piece. Refer IATA Recommended Practice 1689.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $upid = null;

    public function __construct()
    {
        parent::__construct();
        $this->containedItems = new ArrayCollection();
        $this->containedPieces = new ArrayCollection();
        $this->contentProducts = new ArrayCollection();
        $this->customsInformation = new ArrayCollection();
        $this->involvedParties = new ArrayCollection();
        $this->ofShipment = new ArrayCollection();
        $this->securityDeclarations = new ArrayCollection();
        $this->specialHandlingCodes = new ArrayCollection();
    }

    public function isCoload(): ?bool
    {
        return $this->coload;
    }

    public function setCoload(?bool $coload): static
    {
        $this->coload = $coload;

        return $this;
    }

    /**
     * @return Collection<int, Item>
     */
    public function getContainedItems(): Collection
    {
        return $this->containedItems;
    }

    public function addContainedItem(Item $containedItem): static
    {
        if (!$this->containedItems->contains($containedItem)) {
            $this->containedItems->add($containedItem);
        }

        return $this;
    }

    public function removeContainedItem(Item $containedItem): static
    {
        if ($this->containedItems->removeElement($containedItem) && $this->containedItems->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('containedItems');
        }

        return $this;
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getContainedPieces(): Collection
    {
        return $this->containedPieces;
    }

    public function addContainedPiece(Piece $containedPiece): static
    {
        if (!$this->containedPieces->contains($containedPiece)) {
            $this->containedPieces->add($containedPiece);
        }

        return $this;
    }

    public function removeContainedPiece(Piece $containedPiece): static
    {
        if ($this->containedPieces->removeElement($containedPiece) && $this->containedPieces->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('containedPieces');
        }

        return $this;
    }

    public function getContentProductionCountry(): ?string
    {
        return $this->contentProductionCountry;
    }

    public function setContentProductionCountry(?string $contentProductionCountry): static
    {
        $this->contentProductionCountry = $contentProductionCountry;

        return $this;
    }

    /**
     * @return Collection<int, Product>
     */
    public function getContentProducts(): Collection
    {
        return $this->contentProducts;
    }

    public function addContentProduct(Product $contentProduct): static
    {
        if (!$this->contentProducts->contains($contentProduct)) {
            $this->contentProducts->add($contentProduct);
        }

        return $this;
    }

    public function removeContentProduct(Product $contentProduct): static
    {
        if ($this->contentProducts->removeElement($contentProduct) && $this->contentProducts->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('contentProducts');
        }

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

    public function getDimensions(): ?Dimensions
    {
        return $this->dimensions;
    }

    public function setDimensions(?Dimensions $dimensions): static
    {
        $this->dimensions = $dimensions;

        return $this;
    }

    public function getFulfillsUldTypeCode(): ?string
    {
        return $this->fulfillsUldTypeCode;
    }

    public function setFulfillsUldTypeCode(?string $fulfillsUldTypeCode): static
    {
        $this->fulfillsUldTypeCode = $fulfillsUldTypeCode;

        return $this;
    }

    public function getGoodsDescription(): ?string
    {
        return $this->goodsDescription;
    }

    public function setGoodsDescription(?string $goodsDescription): static
    {
        $this->goodsDescription = $goodsDescription;

        return $this;
    }

    public function getGrossWeight(): ?Value
    {
        return $this->grossWeight;
    }

    public function setGrossWeight(?Value $grossWeight): static
    {
        $this->grossWeight = $grossWeight;

        return $this;
    }

    public function getInPiece(): ?Piece
    {
        return $this->inPiece;
    }

    public function setInPiece(?Piece $inPiece): static
    {
        $this->inPiece = $inPiece;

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

    public function getLoadType(): ?LoadType
    {
        return $this->loadType;
    }

    public function setLoadType(?LoadType $loadType): static
    {
        $this->loadType = $loadType;

        return $this;
    }

    public function isNvdForCarriage(): ?bool
    {
        return $this->nvdForCarriage;
    }

    public function setNvdForCarriage(?bool $nvdForCarriage): static
    {
        $this->nvdForCarriage = $nvdForCarriage;

        return $this;
    }

    public function isNvdForCustoms(): ?bool
    {
        return $this->nvdForCustoms;
    }

    public function setNvdForCustoms(?bool $nvdForCustoms): static
    {
        $this->nvdForCustoms = $nvdForCustoms;

        return $this;
    }

    /**
     * @return Collection<int, Shipment>
     */
    public function getOfShipment(): Collection
    {
        return $this->ofShipment;
    }

    public function addOfShipment(Shipment $ofShipment): static
    {
        if (!$this->ofShipment->contains($ofShipment)) {
            $this->ofShipment->add($ofShipment);
        }

        return $this;
    }

    public function removeOfShipment(Shipment $ofShipment): static
    {
        if ($this->ofShipment->removeElement($ofShipment) && $this->ofShipment->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('ofShipment');
        }

        return $this;
    }

    public function getPackageMarkCoded(): ?PackageMarkCode
    {
        return $this->packageMarkCoded;
    }

    public function setPackageMarkCoded(?PackageMarkCode $packageMarkCoded): static
    {
        $this->packageMarkCoded = $packageMarkCoded;

        return $this;
    }

    public function getPackagedeIdentifier(): ?string
    {
        return $this->packagedeIdentifier;
    }

    public function setPackagedeIdentifier(?string $packagedeIdentifier): static
    {
        $this->packagedeIdentifier = $packagedeIdentifier;

        return $this;
    }

    public function getPackagingType(): ?PackagingType
    {
        return $this->packagingType;
    }

    public function setPackagingType(?PackagingType $packagingType): static
    {
        $this->packagingType = $packagingType;

        return $this;
    }

    /**
     * @return Collection<int, SecurityDeclaration>
     */
    public function getSecurityDeclarations(): Collection
    {
        return $this->securityDeclarations;
    }

    public function addSecurityDeclaration(SecurityDeclaration $securityDeclaration): static
    {
        if (!$this->securityDeclarations->contains($securityDeclaration)) {
            $this->securityDeclarations->add($securityDeclaration);
        }

        return $this;
    }

    public function removeSecurityDeclaration(SecurityDeclaration $securityDeclaration): static
    {
        if ($this->securityDeclarations->removeElement($securityDeclaration) && $this->securityDeclarations->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('securityDeclarations');
        }

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getShippingMarks(): ?array
    {
        return $this->shippingMarks;
    }

    /**
     * @param list<string>|null $shippingMarks
     */
    public function setShippingMarks(?array $shippingMarks): static
    {
        $this->shippingMarks = $shippingMarks;

        return $this;
    }

    public function getSlac(): ?int
    {
        return $this->slac;
    }

    public function setSlac(?int $slac): static
    {
        $this->slac = $slac;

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

    public function isStackable(): ?bool
    {
        return $this->stackable;
    }

    public function setStackable(?bool $stackable): static
    {
        $this->stackable = $stackable;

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

    public function isTurnable(): ?bool
    {
        return $this->turnable;
    }

    public function setTurnable(?bool $turnable): static
    {
        $this->turnable = $turnable;

        return $this;
    }

    public function getUpid(): ?string
    {
        return $this->upid;
    }

    public function setUpid(?string $upid): static
    {
        $this->upid = $upid;

        return $this;
    }
}
