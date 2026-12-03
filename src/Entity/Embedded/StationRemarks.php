<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Common\Location;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * StationRemarks details
 */
#[ORM\Entity]
class StationRemarks
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Details of the remarks, mandatory.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $remarksText = null;

    /**
     * Reference to the station (Airport), mandatory.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $station = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getRemarksText(): ?string
    {
        return $this->remarksText;
    }

    public function setRemarksText(?string $remarksText): static
    {
        $this->remarksText = $remarksText;

        return $this;
    }

    public function getStation(): ?Location
    {
        return $this->station;
    }

    public function setStation(?Location $station): static
    {
        $this->station = $station;

        return $this;
    }
}
