<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Other identifiers
 */
#[ORM\Entity]
class OtherIdentifier
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Identifier type or description.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $otherIdentifierType = null;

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

    public function getOtherIdentifierType(): ?string
    {
        return $this->otherIdentifierType;
    }

    public function setOtherIdentifierType(?string $otherIdentifierType): static
    {
        $this->otherIdentifierType = $otherIdentifierType;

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
