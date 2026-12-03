<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Grouping of pieces for rating information as per Waybill box 22I
 */
#[ORM\Entity]
class LineItemPackage implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Information about the total weight of a grouping of pieces.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $packageGrossWeight = null;

    /**
     * Integer holding the total slac of a grouping of pieces.
     */
    #[ORM\Column(nullable: true)]
    private ?int $packageSlac = null;

    /**
     * Information about the total volume of a grouping of pieces.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $packageVolume = null;

    /**
     * References to Pieces for which a rate applies.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'line_item_package_piece_references')]
    #[ORM\JoinColumn(name: 'line_item_package_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $pieceReferences;

    /**
     * Relational collections explicitly set to `[]`; a non-empty collection is never read from here.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $explicitlyEmptyCollections = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->pieceReferences = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getPackageGrossWeight(): ?Value
    {
        return $this->packageGrossWeight;
    }

    public function setPackageGrossWeight(?Value $packageGrossWeight): static
    {
        $this->packageGrossWeight = $packageGrossWeight;

        return $this;
    }

    public function getPackageSlac(): ?int
    {
        return $this->packageSlac;
    }

    public function setPackageSlac(?int $packageSlac): static
    {
        $this->packageSlac = $packageSlac;

        return $this;
    }

    public function getPackageVolume(): ?Value
    {
        return $this->packageVolume;
    }

    public function setPackageVolume(?Value $packageVolume): static
    {
        $this->packageVolume = $packageVolume;

        return $this;
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getPieceReferences(): Collection
    {
        return $this->pieceReferences;
    }

    public function addPieceReference(Piece $pieceReference): static
    {
        if (!$this->pieceReferences->contains($pieceReference)) {
            $this->pieceReferences->add($pieceReference);
        }

        return $this;
    }

    public function removePieceReference(Piece $pieceReference): static
    {
        if ($this->pieceReferences->removeElement($pieceReference) && $this->pieceReferences->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('pieceReferences');
        }

        return $this;
    }

    public function isCollectionExplicitlyEmpty(string $propertyName): bool
    {
        return \in_array($propertyName, $this->explicitlyEmptyCollections ?? [], true);
    }

    public function markCollectionExplicitlyEmpty(string $propertyName): static
    {
        if (!$this->isCollectionExplicitlyEmpty($propertyName)) {
            $this->explicitlyEmptyCollections = [...($this->explicitlyEmptyCollections ?? []), $propertyName];
        }

        return $this;
    }

    public function clearCollectionExplicitlyEmpty(string $propertyName): static
    {
        $remaining = array_values(array_filter(
            $this->explicitlyEmptyCollections ?? [],
            static fn (string $name): bool => $name !== $propertyName,
        ));
        $this->explicitlyEmptyCollections = [] === $remaining ? null : $remaining;

        return $this;
    }
}
