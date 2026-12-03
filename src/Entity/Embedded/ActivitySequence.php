<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsActivity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Embedded object to create a sequence of Activities in the context of a Service
 */
#[ORM\Entity]
class ActivitySequence
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Reference to the Activity that is performed as part of a Service.
     */
    #[ORM\ManyToOne(targetEntity: LogisticsActivity::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LogisticsActivity $activity = null;

    /**
     * Short text to detail sequence number (alphanumeric).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $sequenceNumber = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getActivity(): ?LogisticsActivity
    {
        return $this->activity;
    }

    public function setActivity(?LogisticsActivity $activity): static
    {
        $this->activity = $activity;

        return $this;
    }

    public function getSequenceNumber(): ?string
    {
        return $this->sequenceNumber;
    }

    public function setSequenceNumber(?string $sequenceNumber): static
    {
        $this->sequenceNumber = $sequenceNumber;

        return $this;
    }
}
