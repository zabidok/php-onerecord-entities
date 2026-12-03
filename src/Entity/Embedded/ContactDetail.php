<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Enum\ContactDetailType;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Contact details
 */
#[ORM\Entity]
class ContactDetail
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Type of the contact details, e.g. Phone number, Mail address.
     */
    #[ORM\ManyToOne(targetEntity: ContactDetailType::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ContactDetailType $contactDetailType = null;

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

    public function getContactDetailType(): ?ContactDetailType
    {
        return $this->contactDetailType;
    }

    public function setContactDetailType(?ContactDetailType $contactDetailType): static
    {
        $this->contactDetailType = $contactDetailType;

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
