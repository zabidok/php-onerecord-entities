<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\Dimensions;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Shipment details
 */
#[ORM\Entity]
class Shipment extends LogisticsObject
{
    /**
     * Customs details.
     *
     * @var Collection<int, CustomsInformation>
     */
    #[ORM\ManyToMany(targetEntity: CustomsInformation::class)]
    #[ORM\JoinTable(name: 'shipment_customs_information')]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'customs_information_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $customsInformation;

    /**
     * Description of goods, for the BookingShipment the commodity list defined by Modernizing Cargo Distribution MCD working group can be used as a referential.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $goodsDescription = null;

    /**
     * Standard codes as defined by UNCEFACT and ICC that correspond to international rules for the interpretation of the most commonly used trade terms in different countries. UNECE recommendation n. 5 Incoterms 2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $incoterms = null;

    /**
     * Insurance details.
     */
    #[ORM\ManyToOne(targetEntity: Insurance::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Insurance $insurance = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'shipment_involved_parties')]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * References to the Pieces that are part of this Shipment.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'shipment_pieces')]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $pieces;

    /**
     * Security details of the piece.
     *
     * @var Collection<int, SecurityDeclaration>
     */
    #[ORM\ManyToMany(targetEntity: SecurityDeclaration::class)]
    #[ORM\JoinTable(name: 'shipment_security_declarations')]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $securityDeclarations;

    /**
     * Domain owl:Thing.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $textualHandlingInstructions = null;

    /**
     * @deprecated Dimensions of the whole shipment
     *
     * @var Collection<int, Dimensions>
     */
    #[ORM\ManyToMany(targetEntity: Dimensions::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'shipment_total_dimensions')]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'dimensions_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $totalDimensions;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $totalGrossWeight = null;

    /**
     * Total volume fo the volume piece group.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $totalVolume = null;

    /**
     * Reference to the Waybill of the shipment.
     */
    #[ORM\ManyToOne(targetEntity: Waybill::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Waybill $waybill = null;

    public function __construct()
    {
        parent::__construct();
        $this->customsInformation = new ArrayCollection();
        $this->involvedParties = new ArrayCollection();
        $this->pieces = new ArrayCollection();
        $this->securityDeclarations = new ArrayCollection();
        $this->totalDimensions = new ArrayCollection();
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

    public function getGoodsDescription(): ?string
    {
        return $this->goodsDescription;
    }

    public function setGoodsDescription(?string $goodsDescription): static
    {
        $this->goodsDescription = $goodsDescription;

        return $this;
    }

    public function getIncoterms(): ?string
    {
        return $this->incoterms;
    }

    public function setIncoterms(?string $incoterms): static
    {
        $this->incoterms = $incoterms;

        return $this;
    }

    public function getInsurance(): ?Insurance
    {
        return $this->insurance;
    }

    public function setInsurance(?Insurance $insurance): static
    {
        $this->insurance = $insurance;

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

    /**
     * @return Collection<int, Piece>
     */
    public function getPieces(): Collection
    {
        return $this->pieces;
    }

    public function addPiece(Piece $piece): static
    {
        if (!$this->pieces->contains($piece)) {
            $this->pieces->add($piece);
        }

        return $this;
    }

    public function removePiece(Piece $piece): static
    {
        if ($this->pieces->removeElement($piece) && $this->pieces->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('pieces');
        }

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

    /**
     * @return Collection<int, Dimensions>
     */
    #[\Deprecated]
    public function getTotalDimensions(): Collection
    {
        return $this->totalDimensions;
    }

    #[\Deprecated]
    public function addTotalDimension(Dimensions $totalDimension): static
    {
        if (!$this->totalDimensions->contains($totalDimension)) {
            $this->totalDimensions->add($totalDimension);
        }

        return $this;
    }

    #[\Deprecated]
    public function removeTotalDimension(Dimensions $totalDimension): static
    {
        if ($this->totalDimensions->removeElement($totalDimension) && $this->totalDimensions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('totalDimensions');
        }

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

    public function getTotalVolume(): ?Value
    {
        return $this->totalVolume;
    }

    public function setTotalVolume(?Value $totalVolume): static
    {
        $this->totalVolume = $totalVolume;

        return $this;
    }

    public function getWaybill(): ?Waybill
    {
        return $this->waybill;
    }

    public function setWaybill(?Waybill $waybill): static
    {
        $this->waybill = $waybill;

        return $this;
    }
}
