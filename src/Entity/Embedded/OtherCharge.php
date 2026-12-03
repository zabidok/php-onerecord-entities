<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\EntitlementCode;
use Zabidok\OneRecordEntities\Entity\CodeList\OtherChargeCode;
use Zabidok\OneRecordEntities\Entity\CodeList\PrepaidCollectIndicator;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Other Charge details from AWB as per bullet point 19 - data element 23 from AWB
 */
#[ORM\Entity]
class OtherCharge
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: PrepaidCollectIndicator::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PrepaidCollectIndicator $chargePaymentType = null;

    /**
     * Double describing the time or item basis quantity of a charge.
     */
    #[ORM\Column(nullable: true)]
    private ?float $chargeQuantity = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: EntitlementCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?EntitlementCode $entitlement = null;

    /**
     * String indicating if the Other Charge Location is Origin (O) or Transit (T) or Destination(D).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $locationIndicator = null;

    /**
     * Other Charge amount.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $otherChargeAmount = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: OtherChargeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?OtherChargeCode $otherChargeCode = null;

    /**
     * String describing the reason for a charge.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $reasonDescription = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getChargePaymentType(): ?PrepaidCollectIndicator
    {
        return $this->chargePaymentType;
    }

    public function setChargePaymentType(?PrepaidCollectIndicator $chargePaymentType): static
    {
        $this->chargePaymentType = $chargePaymentType;

        return $this;
    }

    public function getChargeQuantity(): ?float
    {
        return $this->chargeQuantity;
    }

    public function setChargeQuantity(?float $chargeQuantity): static
    {
        $this->chargeQuantity = $chargeQuantity;

        return $this;
    }

    public function getEntitlement(): ?EntitlementCode
    {
        return $this->entitlement;
    }

    public function setEntitlement(?EntitlementCode $entitlement): static
    {
        $this->entitlement = $entitlement;

        return $this;
    }

    public function getLocationIndicator(): ?string
    {
        return $this->locationIndicator;
    }

    public function setLocationIndicator(?string $locationIndicator): static
    {
        $this->locationIndicator = $locationIndicator;

        return $this;
    }

    public function getOtherChargeAmount(): ?CurrencyValue
    {
        return $this->otherChargeAmount;
    }

    public function setOtherChargeAmount(?CurrencyValue $otherChargeAmount): static
    {
        $this->otherChargeAmount = $otherChargeAmount;

        return $this;
    }

    public function getOtherChargeCode(): ?OtherChargeCode
    {
        return $this->otherChargeCode;
    }

    public function setOtherChargeCode(?OtherChargeCode $otherChargeCode): static
    {
        $this->otherChargeCode = $otherChargeCode;

        return $this;
    }

    public function getReasonDescription(): ?string
    {
        return $this->reasonDescription;
    }

    public function setReasonDescription(?string $reasonDescription): static
    {
        $this->reasonDescription = $reasonDescription;

        return $this;
    }
}
