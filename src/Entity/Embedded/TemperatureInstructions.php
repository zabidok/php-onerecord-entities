<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * TemperatureInstructions details
 */
#[ORM\Entity]
class TemperatureInstructions
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Maximum temperature of the range.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $maxTemperature = null;

    /**
     * Minimum temperature of the range.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $minTemperature = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getMaxTemperature(): ?Value
    {
        return $this->maxTemperature;
    }

    public function setMaxTemperature(?Value $maxTemperature): static
    {
        $this->maxTemperature = $maxTemperature;

        return $this;
    }

    public function getMinTemperature(): ?Value
    {
        return $this->minTemperature;
    }

    public function setMinTemperature(?Value $minTemperature): static
    {
        $this->minTemperature = $minTemperature;

        return $this;
    }
}
