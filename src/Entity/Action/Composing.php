<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Action;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAction;
use Zabidok\OneRecordEntities\Entity\Common\LoadingMaterial;
use Zabidok\OneRecordEntities\Entity\Common\LoadingUnit;
use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Zabidok\OneRecordEntities\Generated\Enum\CompositionType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Action to describe build-up or break-down of LoadingUnits
 */
#[ORM\Entity]
class Composing extends LogisticsAction
{
    /**
     * References to the Materials being built-up or broken-down.
     *
     * @var Collection<int, LoadingMaterial>
     */
    #[ORM\ManyToMany(targetEntity: LoadingMaterial::class)]
    #[ORM\JoinTable(name: 'composing_composed_materials')]
    #[ORM\JoinColumn(name: 'composing_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'loading_material_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $composedMaterials;

    /**
     * References to the Pieces being built-up or broken-down.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'composing_composed_pieces')]
    #[ORM\JoinColumn(name: 'composing_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $composedPieces;

    /**
     * Enum stating whether the CompositionAction describes build-up or break-down.
     */
    #[ORM\Column(enumType: CompositionType::class, nullable: true)]
    private ?CompositionType $compositionType = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: LoadingUnit::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LoadingUnit $loadingUnit = null;

    public function __construct()
    {
        parent::__construct();
        $this->composedMaterials = new ArrayCollection();
        $this->composedPieces = new ArrayCollection();
    }

    /**
     * @return Collection<int, LoadingMaterial>
     */
    public function getComposedMaterials(): Collection
    {
        return $this->composedMaterials;
    }

    public function addComposedMaterial(LoadingMaterial $composedMaterial): static
    {
        if (!$this->composedMaterials->contains($composedMaterial)) {
            $this->composedMaterials->add($composedMaterial);
        }

        return $this;
    }

    public function removeComposedMaterial(LoadingMaterial $composedMaterial): static
    {
        if ($this->composedMaterials->removeElement($composedMaterial) && $this->composedMaterials->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('composedMaterials');
        }

        return $this;
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getComposedPieces(): Collection
    {
        return $this->composedPieces;
    }

    public function addComposedPiece(Piece $composedPiece): static
    {
        if (!$this->composedPieces->contains($composedPiece)) {
            $this->composedPieces->add($composedPiece);
        }

        return $this;
    }

    public function removeComposedPiece(Piece $composedPiece): static
    {
        if ($this->composedPieces->removeElement($composedPiece) && $this->composedPieces->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('composedPieces');
        }

        return $this;
    }

    public function getCompositionType(): ?CompositionType
    {
        return $this->compositionType;
    }

    public function setCompositionType(?CompositionType $compositionType): static
    {
        $this->compositionType = $compositionType;

        return $this;
    }

    public function getLoadingUnit(): ?LoadingUnit
    {
        return $this->loadingUnit;
    }

    public function setLoadingUnit(?LoadingUnit $loadingUnit): static
    {
        $this->loadingUnit = $loadingUnit;

        return $this;
    }
}
