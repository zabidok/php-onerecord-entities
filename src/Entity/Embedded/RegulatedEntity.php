<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\CodeList\RegulatedEntityCategoryCode;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Regulated Entity
 */
#[ORM\Entity]
class RegulatedEntity
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Reference to the Organization for which the RegulatedEntity information is valid.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $owningOrganization = null;

    /**
     * Category code of the Regulated Entity.
     */
    #[ORM\ManyToOne(targetEntity: RegulatedEntityCategoryCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?RegulatedEntityCategoryCode $regulatedEntityCategory = null;

    /**
     * Expiry date 4 digits month/year.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $regulatedEntityExpiryDate = null;

    /**
     * Regulated entity identifier as per IATA e-CSD/CSD Resolution 65.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $regulatedEntityIdentifier = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getOwningOrganization(): ?Organization
    {
        return $this->owningOrganization;
    }

    public function setOwningOrganization(?Organization $owningOrganization): static
    {
        $this->owningOrganization = $owningOrganization;

        return $this;
    }

    public function getRegulatedEntityCategory(): ?RegulatedEntityCategoryCode
    {
        return $this->regulatedEntityCategory;
    }

    public function setRegulatedEntityCategory(?RegulatedEntityCategoryCode $regulatedEntityCategory): static
    {
        $this->regulatedEntityCategory = $regulatedEntityCategory;

        return $this;
    }

    public function getRegulatedEntityExpiryDate(): ?\DateTimeImmutable
    {
        return $this->regulatedEntityExpiryDate;
    }

    public function setRegulatedEntityExpiryDate(?\DateTimeImmutable $regulatedEntityExpiryDate): static
    {
        $this->regulatedEntityExpiryDate = $regulatedEntityExpiryDate;

        return $this;
    }

    public function getRegulatedEntityIdentifier(): ?string
    {
        return $this->regulatedEntityIdentifier;
    }

    public function setRegulatedEntityIdentifier(?string $regulatedEntityIdentifier): static
    {
        $this->regulatedEntityIdentifier = $regulatedEntityIdentifier;

        return $this;
    }
}
