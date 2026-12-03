<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\CurrencyValue;
use Zabidok\OneRecordEntities\Entity\Embedded\Dimensions;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Item details
 */
#[ORM\Entity]
class Item extends PhysicalLogisticsObject
{
    /**
     * Production batch number / reference.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $batchNumber = null;

    /**
     * Dimensions details.
     */
    #[ORM\ManyToOne(targetEntity: Dimensions::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Dimensions $dimensions = null;

    /**
     * Product expiry date - e.g. for perishables goods or goods with programmed obsolescence.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $expiryDate = null;

    /**
     * Reference to the Piece this Item or Piece is contained in.
     */
    #[ORM\ManyToOne(targetEntity: Piece::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Piece $inPiece = null;

    /**
     * Quantity of the item when applicable, with associated units of measure.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $itemQuantity = null;

    /**
     * Production lot number / reference.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $lotNumber = null;

    /**
     * Reference to the Product describing the Item.
     */
    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Product $ofProduct = null;

    /**
     * Production country details. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $productionCountry = null;

    /**
     * Production date.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $productionDate = null;

    /**
     * Product quantity for unit price - e.g. 12 (eggs for one USD 1).
     */
    #[ORM\Column(nullable: true)]
    private ?float $quantityForUnitPrice = null;

    /**
     * Item target country. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $targetCountry = null;

    /**
     * Product price per unit in the base.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $unitPrice = null;

    /**
     * Weight of the item.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $weight = null;

    public function getBatchNumber(): ?string
    {
        return $this->batchNumber;
    }

    public function setBatchNumber(?string $batchNumber): static
    {
        $this->batchNumber = $batchNumber;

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

    public function getExpiryDate(): ?\DateTimeImmutable
    {
        return $this->expiryDate;
    }

    public function setExpiryDate(?\DateTimeImmutable $expiryDate): static
    {
        $this->expiryDate = $expiryDate;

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

    public function getItemQuantity(): ?Value
    {
        return $this->itemQuantity;
    }

    public function setItemQuantity(?Value $itemQuantity): static
    {
        $this->itemQuantity = $itemQuantity;

        return $this;
    }

    public function getLotNumber(): ?string
    {
        return $this->lotNumber;
    }

    public function setLotNumber(?string $lotNumber): static
    {
        $this->lotNumber = $lotNumber;

        return $this;
    }

    public function getOfProduct(): ?Product
    {
        return $this->ofProduct;
    }

    public function setOfProduct(?Product $ofProduct): static
    {
        $this->ofProduct = $ofProduct;

        return $this;
    }

    public function getProductionCountry(): ?string
    {
        return $this->productionCountry;
    }

    public function setProductionCountry(?string $productionCountry): static
    {
        $this->productionCountry = $productionCountry;

        return $this;
    }

    public function getProductionDate(): ?\DateTimeImmutable
    {
        return $this->productionDate;
    }

    public function setProductionDate(?\DateTimeImmutable $productionDate): static
    {
        $this->productionDate = $productionDate;

        return $this;
    }

    public function getQuantityForUnitPrice(): ?float
    {
        return $this->quantityForUnitPrice;
    }

    public function setQuantityForUnitPrice(?float $quantityForUnitPrice): static
    {
        $this->quantityForUnitPrice = $quantityForUnitPrice;

        return $this;
    }

    public function getTargetCountry(): ?string
    {
        return $this->targetCountry;
    }

    public function setTargetCountry(?string $targetCountry): static
    {
        $this->targetCountry = $targetCountry;

        return $this;
    }

    public function getUnitPrice(): ?CurrencyValue
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(?CurrencyValue $unitPrice): static
    {
        $this->unitPrice = $unitPrice;

        return $this;
    }

    public function getWeight(): ?Value
    {
        return $this->weight;
    }

    public function setWeight(?Value $weight): static
    {
        $this->weight = $weight;

        return $this;
    }
}
