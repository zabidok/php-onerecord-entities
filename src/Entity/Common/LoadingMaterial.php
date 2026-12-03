<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Doctrine\ORM\Mapping as ORM;

/**
 * LoadingMaterial describes transportable, complementary non-Piece objects such as dry ice or nets
 */
#[ORM\Entity]
class LoadingMaterial extends PhysicalLogisticsObject
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Manufacturing company details and contacts.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $manufacturer = null;

    /**
     * Model of the LoadingMaterial if any.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $materialModel = null;

    /**
     * Type of the LoadingMaterial.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $materialType = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $serialNumber = null;

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getManufacturer(): ?Organization
    {
        return $this->manufacturer;
    }

    public function setManufacturer(?Organization $manufacturer): static
    {
        $this->manufacturer = $manufacturer;

        return $this;
    }

    public function getMaterialModel(): ?string
    {
        return $this->materialModel;
    }

    public function setMaterialModel(?string $materialModel): static
    {
        $this->materialModel = $materialModel;

        return $this;
    }

    public function getMaterialType(): ?string
    {
        return $this->materialType;
    }

    public function setMaterialType(?string $materialType): static
    {
        $this->materialType = $materialType;

        return $this;
    }

    public function getSerialNumber(): ?string
    {
        return $this->serialNumber;
    }

    public function setSerialNumber(?string $serialNumber): static
    {
        $this->serialNumber = $serialNumber;

        return $this;
    }
}
