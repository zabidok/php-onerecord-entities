<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\LiveAnimals;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Details of the pieces (Live animals) of the permit and specific information such as quantity measured and used to date quota
 */
#[ORM\Entity]
class EpermitConsignment extends LogisticsObject
{
    /**
     * Reference to te pieces (Live Animals) of the permit.
     */
    #[ORM\ManyToOne(targetEntity: PieceLiveAnimals::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?PieceLiveAnimals $consignmentItems = null;

    /**
     * Reference to the Epermit of the consignment.
     */
    #[ORM\ManyToOne(targetEntity: LiveAnimalsEpermit::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LiveAnimalsEpermit $epermit = null;

    /**
     * Quantity measured by the examining authority (box 14).
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $examiningQuantity = null;

    /**
     * total number of specimens exported in the current calendar year and the current annual quota for the species concerned (box 11a).
     */
    #[ORM\Column(nullable: true)]
    private ?int $usedToDateQuotaQuantity = null;

    public function getConsignmentItems(): ?PieceLiveAnimals
    {
        return $this->consignmentItems;
    }

    public function setConsignmentItems(?PieceLiveAnimals $consignmentItems): static
    {
        $this->consignmentItems = $consignmentItems;

        return $this;
    }

    public function getEpermit(): ?LiveAnimalsEpermit
    {
        return $this->epermit;
    }

    public function setEpermit(?LiveAnimalsEpermit $epermit): static
    {
        $this->epermit = $epermit;

        return $this;
    }

    public function getExaminingQuantity(): ?Value
    {
        return $this->examiningQuantity;
    }

    public function setExaminingQuantity(?Value $examiningQuantity): static
    {
        $this->examiningQuantity = $examiningQuantity;

        return $this;
    }

    public function getUsedToDateQuotaQuantity(): ?int
    {
        return $this->usedToDateQuotaQuantity;
    }

    public function setUsedToDateQuotaQuantity(?int $usedToDateQuotaQuantity): static
    {
        $this->usedToDateQuotaQuantity = $usedToDateQuotaQuantity;

        return $this;
    }
}
