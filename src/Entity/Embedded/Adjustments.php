<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Adjustments in the context of CASS records
 */
#[ORM\Entity]
class Adjustments
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Number of the adjustment.
     */
    #[ORM\Column(nullable: true)]
    private ?int $correctionNumber = null;

    /**
     * Serial Number of the correction.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $correctionSerialNumber = null;

    /**
     * A free text for user to include a reason for correction.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $reasonsForAdjustments = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getCorrectionNumber(): ?int
    {
        return $this->correctionNumber;
    }

    public function setCorrectionNumber(?int $correctionNumber): static
    {
        $this->correctionNumber = $correctionNumber;

        return $this;
    }

    public function getCorrectionSerialNumber(): ?string
    {
        return $this->correctionSerialNumber;
    }

    public function setCorrectionSerialNumber(?string $correctionSerialNumber): static
    {
        $this->correctionSerialNumber = $correctionSerialNumber;

        return $this;
    }

    public function getReasonsForAdjustments(): ?string
    {
        return $this->reasonsForAdjustments;
    }

    public function setReasonsForAdjustments(?string $reasonsForAdjustments): static
    {
        $this->reasonsForAdjustments = $reasonsForAdjustments;

        return $this;
    }
}
