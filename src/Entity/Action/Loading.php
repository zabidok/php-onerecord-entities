<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Action;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAction;
use Zabidok\OneRecordEntities\Entity\Common\LoadingMaterial;
use Zabidok\OneRecordEntities\Entity\Common\LoadingUnit;
use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Zabidok\OneRecordEntities\Entity\Core\TransportMeans;
use Zabidok\OneRecordEntities\Generated\Enum\LoadingType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Action to describe onloading or offloading TransportMeans
 */
#[ORM\Entity]
class Loading extends LogisticsAction
{
    /**
     * References to Materials onloaded or offloaded.
     *
     * @var Collection<int, LoadingMaterial>
     */
    #[ORM\ManyToMany(targetEntity: LoadingMaterial::class)]
    #[ORM\JoinTable(name: 'loading_loaded_materials')]
    #[ORM\JoinColumn(name: 'loading_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'loading_material_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $loadedMaterials;

    /**
     * References to Pieces onloaded or offloaded.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'loading_loaded_pieces')]
    #[ORM\JoinColumn(name: 'loading_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $loadedPieces;

    /**
     * References to LoadingUnits onloaded or offloaded.
     *
     * @var Collection<int, LoadingUnit>
     */
    #[ORM\ManyToMany(targetEntity: LoadingUnit::class)]
    #[ORM\JoinTable(name: 'loading_loaded_units')]
    #[ORM\JoinColumn(name: 'loading_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'loading_unit_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $loadedUnits;

    /**
     * Short text stating the loading position in the TransportMeans.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $loadingPositionIdentifier = null;

    /**
     * Enum stating whether the LoadingAction describes onloading or offloading.
     */
    #[ORM\Column(enumType: LoadingType::class, nullable: true)]
    private ?LoadingType $loadingType = null;

    /**
     * Reference to the TransportMeans that is being onloaded or offloaded.
     */
    #[ORM\ManyToOne(targetEntity: TransportMeans::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportMeans $onTransportMeans = null;

    public function __construct()
    {
        parent::__construct();
        $this->loadedMaterials = new ArrayCollection();
        $this->loadedPieces = new ArrayCollection();
        $this->loadedUnits = new ArrayCollection();
    }

    /**
     * @return Collection<int, LoadingMaterial>
     */
    public function getLoadedMaterials(): Collection
    {
        return $this->loadedMaterials;
    }

    public function addLoadedMaterial(LoadingMaterial $loadedMaterial): static
    {
        if (!$this->loadedMaterials->contains($loadedMaterial)) {
            $this->loadedMaterials->add($loadedMaterial);
        }

        return $this;
    }

    public function removeLoadedMaterial(LoadingMaterial $loadedMaterial): static
    {
        if ($this->loadedMaterials->removeElement($loadedMaterial) && $this->loadedMaterials->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('loadedMaterials');
        }

        return $this;
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getLoadedPieces(): Collection
    {
        return $this->loadedPieces;
    }

    public function addLoadedPiece(Piece $loadedPiece): static
    {
        if (!$this->loadedPieces->contains($loadedPiece)) {
            $this->loadedPieces->add($loadedPiece);
        }

        return $this;
    }

    public function removeLoadedPiece(Piece $loadedPiece): static
    {
        if ($this->loadedPieces->removeElement($loadedPiece) && $this->loadedPieces->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('loadedPieces');
        }

        return $this;
    }

    /**
     * @return Collection<int, LoadingUnit>
     */
    public function getLoadedUnits(): Collection
    {
        return $this->loadedUnits;
    }

    public function addLoadedUnit(LoadingUnit $loadedUnit): static
    {
        if (!$this->loadedUnits->contains($loadedUnit)) {
            $this->loadedUnits->add($loadedUnit);
        }

        return $this;
    }

    public function removeLoadedUnit(LoadingUnit $loadedUnit): static
    {
        if ($this->loadedUnits->removeElement($loadedUnit) && $this->loadedUnits->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('loadedUnits');
        }

        return $this;
    }

    public function getLoadingPositionIdentifier(): ?string
    {
        return $this->loadingPositionIdentifier;
    }

    public function setLoadingPositionIdentifier(?string $loadingPositionIdentifier): static
    {
        $this->loadingPositionIdentifier = $loadingPositionIdentifier;

        return $this;
    }

    public function getLoadingType(): ?LoadingType
    {
        return $this->loadingType;
    }

    public function setLoadingType(?LoadingType $loadingType): static
    {
        $this->loadingType = $loadingType;

        return $this;
    }

    public function getOnTransportMeans(): ?TransportMeans
    {
        return $this->onTransportMeans;
    }

    public function setOnTransportMeans(?TransportMeans $onTransportMeans): static
    {
        $this->onTransportMeans = $onTransportMeans;

        return $this;
    }
}
