<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * PieceGroup details
 */
#[ORM\Entity]
#[ORM\Table(name: 'piece_group')]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'dtype', type: 'string')]
#[ORM\DiscriminatorMap(['LoosePiece' => LoosePiece::class, 'ULDBasicPiece' => ULDBasicPiece::class, 'ULDSpecificPiece' => ULDSpecificPiece::class, 'VolumePieceGroup' => VolumePieceGroup::class])]
abstract class PieceGroup
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Weight of dry ice.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $dryIceWeight = null;

    /**
     * Number of pieces in the piece group.
     */
    #[ORM\Column(nullable: true)]
    private ?int $pieceGroupCount = null;

    /**
     * Total gross weight of the piece group.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $pieceGroupGrossWeight = null;

    /**
     * Identifier of the piece group, increasing integers.
     */
    #[ORM\Column(nullable: true)]
    private ?int $pieceGroupId = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getDryIceWeight(): ?Value
    {
        return $this->dryIceWeight;
    }

    public function setDryIceWeight(?Value $dryIceWeight): static
    {
        $this->dryIceWeight = $dryIceWeight;

        return $this;
    }

    public function getPieceGroupCount(): ?int
    {
        return $this->pieceGroupCount;
    }

    public function setPieceGroupCount(?int $pieceGroupCount): static
    {
        $this->pieceGroupCount = $pieceGroupCount;

        return $this;
    }

    public function getPieceGroupGrossWeight(): ?Value
    {
        return $this->pieceGroupGrossWeight;
    }

    public function setPieceGroupGrossWeight(?Value $pieceGroupGrossWeight): static
    {
        $this->pieceGroupGrossWeight = $pieceGroupGrossWeight;

        return $this;
    }

    public function getPieceGroupId(): ?int
    {
        return $this->pieceGroupId;
    }

    public function setPieceGroupId(?int $pieceGroupId): static
    {
        $this->pieceGroupId = $pieceGroupId;

        return $this;
    }
}
