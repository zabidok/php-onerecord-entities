<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Packaging details
 */
#[ORM\Entity]
class PackagingType extends LogisticsObject
{
    /**
     * Piece on which the Packaging type is applicable.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'packaging_type_applied_on_pieces')]
    #[ORM\JoinColumn(name: 'packaging_type_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $appliedOnPieces;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Packaging type identifier as per UNECE Rec 21 Annex V and VI e.g. 1A - Drum, steel - Packaging material code. Identifies the Logistic Unit package type. UN Recommendation on Transport of Dangerous Goods, Model Regulations.
     */
    #[ORM\Column(nullable: true)]
    private ?string $typeCode = null;

    public function __construct()
    {
        parent::__construct();
        $this->appliedOnPieces = new ArrayCollection();
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getAppliedOnPieces(): Collection
    {
        return $this->appliedOnPieces;
    }

    public function addAppliedOnPiece(Piece $appliedOnPiece): static
    {
        if (!$this->appliedOnPieces->contains($appliedOnPiece)) {
            $this->appliedOnPieces->add($appliedOnPiece);
        }

        return $this;
    }

    public function removeAppliedOnPiece(Piece $appliedOnPiece): static
    {
        if ($this->appliedOnPieces->removeElement($appliedOnPiece) && $this->appliedOnPieces->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('appliedOnPieces');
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

    public function getTypeCode(): ?string
    {
        return $this->typeCode;
    }

    public function setTypeCode(?string $typeCode): static
    {
        $this->typeCode = $typeCode;

        return $this;
    }
}
