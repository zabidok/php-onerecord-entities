<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\CurrencyCode;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Embedded object to transmit currencies
 */
#[ORM\Entity]
class CurrencyValue
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Information about the currency used in a CurrencyValue. Create an instance of CurrencyCode based on ISO 4217.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?CurrencyCode $currencyUnit = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?float $numericalValue = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getCurrencyUnit(): ?CurrencyCode
    {
        return $this->currencyUnit;
    }

    public function setCurrencyUnit(?CurrencyCode $currencyUnit): static
    {
        $this->currencyUnit = $currencyUnit;

        return $this;
    }

    public function getNumericalValue(): ?float
    {
        return $this->numericalValue;
    }

    public function setNumericalValue(?float $numericalValue): static
    {
        $this->numericalValue = $numericalValue;

        return $this;
    }
}
