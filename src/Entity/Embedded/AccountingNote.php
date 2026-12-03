<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Embedded object used for AWB mapping (box 10)
 */
#[ORM\Entity]
class AccountingNote
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * String holding accounting information (AWB box 10).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $accountingNoteIdentifier = null;

    /**
     * String holding the identifier in an accounting note (AWB box 10).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $accountingNoteText = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getAccountingNoteIdentifier(): ?string
    {
        return $this->accountingNoteIdentifier;
    }

    public function setAccountingNoteIdentifier(?string $accountingNoteIdentifier): static
    {
        $this->accountingNoteIdentifier = $accountingNoteIdentifier;

        return $this;
    }

    public function getAccountingNoteText(): ?string
    {
        return $this->accountingNoteText;
    }

    public function setAccountingNoteText(?string $accountingNoteText): static
    {
        $this->accountingNoteText = $accountingNoteText;

        return $this;
    }
}
