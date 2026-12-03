<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\Embedded\Characteristic;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Product details
 */
#[ORM\Entity]
class Product extends LogisticsObject
{
    /**
     * Indicates the specific commodity on which the rate class code is applied.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commodityItemNumber = null;

    /**
     * Reference to the Items or Pieces in which the product can be found.
     *
     * @var Collection<int, PhysicalLogisticsObject>
     */
    #[ORM\ManyToMany(targetEntity: PhysicalLogisticsObject::class)]
    #[ORM\JoinTable(name: 'product_described_objects')]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $describedObjects;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Harmonized Commodity code, refer to hsType used. 6 minimum digits are expected.
     */
    #[ORM\Column(nullable: true)]
    private ?string $hsCode = null;

    /**
     * Commodity description.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $hsCommodityDescription = null;

    /**
     * If no Code provided, name of commodity.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $hsCommodityName = null;

    /**
     * Reference identifying the type of standard code to be used for the Commodity Classification (Brussels Tariff Nomenclature, EU Harmonized System Code, UN Standard International Trade Classification). Mandatory if the commodity code is more than 6 digits.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $hsType = null;

    /**
     * Manufacturing company details and contacts.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $manufacturer = null;

    /**
     * Characteristics of the product.
     *
     * @var Collection<int, Characteristic>
     */
    #[ORM\ManyToMany(targetEntity: Characteristic::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'product_other_characteristics')]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'characteristic_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherCharacteristics;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'product_other_identifiers')]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Manufacturer's unique product identifier.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $uniqueIdentifier = null;

    public function __construct()
    {
        parent::__construct();
        $this->describedObjects = new ArrayCollection();
        $this->otherCharacteristics = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
    }

    public function getCommodityItemNumber(): ?string
    {
        return $this->commodityItemNumber;
    }

    public function setCommodityItemNumber(?string $commodityItemNumber): static
    {
        $this->commodityItemNumber = $commodityItemNumber;

        return $this;
    }

    /**
     * @return Collection<int, PhysicalLogisticsObject>
     */
    public function getDescribedObjects(): Collection
    {
        return $this->describedObjects;
    }

    public function addDescribedObject(PhysicalLogisticsObject $describedObject): static
    {
        if (!$this->describedObjects->contains($describedObject)) {
            $this->describedObjects->add($describedObject);
        }

        return $this;
    }

    public function removeDescribedObject(PhysicalLogisticsObject $describedObject): static
    {
        if ($this->describedObjects->removeElement($describedObject) && $this->describedObjects->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('describedObjects');
        }

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getHsCode(): ?string
    {
        return $this->hsCode;
    }

    public function setHsCode(?string $hsCode): static
    {
        $this->hsCode = $hsCode;

        return $this;
    }

    public function getHsCommodityDescription(): ?string
    {
        return $this->hsCommodityDescription;
    }

    public function setHsCommodityDescription(?string $hsCommodityDescription): static
    {
        $this->hsCommodityDescription = $hsCommodityDescription;

        return $this;
    }

    public function getHsCommodityName(): ?string
    {
        return $this->hsCommodityName;
    }

    public function setHsCommodityName(?string $hsCommodityName): static
    {
        $this->hsCommodityName = $hsCommodityName;

        return $this;
    }

    public function getHsType(): ?string
    {
        return $this->hsType;
    }

    public function setHsType(?string $hsType): static
    {
        $this->hsType = $hsType;

        return $this;
    }

    public function getManufacturer(): ?Organization
    {
        return $this->manufacturer;
    }

    public function setManufacturer(?Organization $manufacturer): static
    {
        $this->manufacturer = $manufacturer;

        return $this;
    }

    /**
     * @return Collection<int, Characteristic>
     */
    public function getOtherCharacteristics(): Collection
    {
        return $this->otherCharacteristics;
    }

    public function addOtherCharacteristic(Characteristic $otherCharacteristic): static
    {
        if (!$this->otherCharacteristics->contains($otherCharacteristic)) {
            $this->otherCharacteristics->add($otherCharacteristic);
        }

        return $this;
    }

    public function removeOtherCharacteristic(Characteristic $otherCharacteristic): static
    {
        if ($this->otherCharacteristics->removeElement($otherCharacteristic) && $this->otherCharacteristics->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('otherCharacteristics');
        }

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

    public function getUniqueIdentifier(): ?string
    {
        return $this->uniqueIdentifier;
    }

    public function setUniqueIdentifier(?string $uniqueIdentifier): static
    {
        $this->uniqueIdentifier = $uniqueIdentifier;

        return $this;
    }
}
