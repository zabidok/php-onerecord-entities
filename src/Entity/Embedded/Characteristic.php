<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Product additional details
 */
#[ORM\Entity]
class Characteristic
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Product characteristics code - e.g. CLR - Color. Not restricted to a list.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $characteristicType = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $textualValue = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getCharacteristicType(): ?string
    {
        return $this->characteristicType;
    }

    public function setCharacteristicType(?string $characteristicType): static
    {
        $this->characteristicType = $characteristicType;

        return $this;
    }

    public function getTextualValue(): ?string
    {
        return $this->textualValue;
    }

    public function setTextualValue(?string $textualValue): static
    {
        $this->textualValue = $textualValue;

        return $this;
    }
}
