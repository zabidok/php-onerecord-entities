<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\MovementIndicator;
use Zabidok\OneRecordEntities\Generated\Enum\DirectionType;
use Zabidok\OneRecordEntities\Generated\Enum\MovementTimeType;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Times referring to Transport Movements, used to describe specfic times such as Actual Departure time, etc.
 */
#[ORM\Entity]
class MovementTime
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Direction to indicate if it's Inbound or Outbound.
     */
    #[ORM\Column(enumType: DirectionType::class, nullable: true)]
    private ?DirectionType $direction = null;

    /**
     * The milestone list still needs to be defined, it includes elements from CXML Code List 1.92 but is not limited to those values, e.g. block-on and block-off times might be added as a comparison to wheels off and touchdown.
     */
    #[ORM\ManyToOne(targetEntity: MovementIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?MovementIndicator $movementMilestone = null;

    /**
     * The type of time can be Actual, Estimated ot Scheduled.
     */
    #[ORM\Column(enumType: MovementTimeType::class, nullable: true)]
    private ?MovementTimeType $movementTimeType = null;

    /**
     * Timestamp (date and time) of the movement time. If the movement time is recorded asynchronously, the timestamp should reflect the actual time, not when the data was created.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $movementTimestamp = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getDirection(): ?DirectionType
    {
        return $this->direction;
    }

    public function setDirection(?DirectionType $direction): static
    {
        $this->direction = $direction;

        return $this;
    }

    public function getMovementMilestone(): ?MovementIndicator
    {
        return $this->movementMilestone;
    }

    public function setMovementMilestone(?MovementIndicator $movementMilestone): static
    {
        $this->movementMilestone = $movementMilestone;

        return $this;
    }

    public function getMovementTimeType(): ?MovementTimeType
    {
        return $this->movementTimeType;
    }

    public function setMovementTimeType(?MovementTimeType $movementTimeType): static
    {
        $this->movementTimeType = $movementTimeType;

        return $this;
    }

    public function getMovementTimestamp(): ?\DateTimeImmutable
    {
        return $this->movementTimestamp;
    }

    public function setMovementTimestamp(?\DateTimeImmutable $movementTimestamp): static
    {
        $this->movementTimestamp = $movementTimestamp;

        return $this;
    }
}
