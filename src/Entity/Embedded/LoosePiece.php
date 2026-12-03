<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;

/**
 * LoosePiece details
 */
#[ORM\Entity]
class LoosePiece extends PieceGroup
{
    /**
     * Height of a single piece.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $pieceHeight = null;

    /**
     * Length of a single piece.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $pieceLength = null;

    /**
     * Weight of a single piece.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $pieceWeight = null;

    /**
     * Width of a single piece.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $pieceWidth = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $stackable = null;

    /**
     * Total volume fo the volume piece group.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $totalVolume = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $turnable = null;

    public function getPieceHeight(): ?Value
    {
        return $this->pieceHeight;
    }

    public function setPieceHeight(?Value $pieceHeight): static
    {
        $this->pieceHeight = $pieceHeight;

        return $this;
    }

    public function getPieceLength(): ?Value
    {
        return $this->pieceLength;
    }

    public function setPieceLength(?Value $pieceLength): static
    {
        $this->pieceLength = $pieceLength;

        return $this;
    }

    public function getPieceWeight(): ?Value
    {
        return $this->pieceWeight;
    }

    public function setPieceWeight(?Value $pieceWeight): static
    {
        $this->pieceWeight = $pieceWeight;

        return $this;
    }

    public function getPieceWidth(): ?Value
    {
        return $this->pieceWidth;
    }

    public function setPieceWidth(?Value $pieceWidth): static
    {
        $this->pieceWidth = $pieceWidth;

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

    public function getTotalVolume(): ?Value
    {
        return $this->totalVolume;
    }

    public function setTotalVolume(?Value $totalVolume): static
    {
        $this->totalVolume = $totalVolume;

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
}
