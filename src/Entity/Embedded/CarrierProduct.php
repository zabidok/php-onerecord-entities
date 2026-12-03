<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Carrier product details
 */
#[ORM\Entity]
class CarrierProduct
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Carrier's product code.
     */
    #[ORM\Column(nullable: true)]
    private ?string $productCode = null;

    /**
     * Carrier's product description.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $productDescription = null;

    /**
     * Service level code.
     */
    #[ORM\Column(nullable: true)]
    private ?string $serviceLevelCode = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getProductCode(): ?string
    {
        return $this->productCode;
    }

    public function setProductCode(?string $productCode): static
    {
        $this->productCode = $productCode;

        return $this;
    }

    public function getProductDescription(): ?string
    {
        return $this->productDescription;
    }

    public function setProductDescription(?string $productDescription): static
    {
        $this->productDescription = $productDescription;

        return $this;
    }

    public function getServiceLevelCode(): ?string
    {
        return $this->serviceLevelCode;
    }

    public function setServiceLevelCode(?string $serviceLevelCode): static
    {
        $this->serviceLevelCode = $serviceLevelCode;

        return $this;
    }
}
