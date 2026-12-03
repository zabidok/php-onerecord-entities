<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Enum\AccountType;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Account type and number of a Party
 */
#[ORM\Entity]
class AccountNumber
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Type of the account of the account number.
     */
    #[ORM\ManyToOne(targetEntity: AccountType::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?AccountType $accountNumberType = null;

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

    public function getAccountNumberType(): ?AccountType
    {
        return $this->accountNumberType;
    }

    public function setAccountNumberType(?AccountType $accountNumberType): static
    {
        $this->accountNumberType = $accountNumberType;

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
