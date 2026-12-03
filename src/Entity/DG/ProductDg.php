<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\CodeList\ExplosiveCompatibilityGroupCode;
use Zabidok\OneRecordEntities\Entity\CodeList\PackagingDangerLevelCode;
use Zabidok\OneRecordEntities\Entity\Core\Product;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dangerous Goods subtype of Product
 */
#[ORM\Entity]
class ProductDg extends Product
{
    /**
     * Identifies the subsidiary hazard class / division identification containing a numeric field separated by a decimal. There may be , 1 or 2 subsidiary risk classes or divisions. If there is more than one, each should be separated by a comma. The subsidiary risk must be shown in parentheses.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $additionalHazardClassificationId = null;

    /**
     * Contains additional information relating to an approval, permission or other specific detail applicable to the commodity (e.g. Dangerous Goods in excepted quantities).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $authorizationInformation = null;

    /**
     * Dg Radioactive Material.
     */
    #[ORM\ManyToOne(targetEntity: DgProductRadioactive::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?DgProductRadioactive $dgRadioactiveMaterial = null;

    /**
     * Specifies the reference to the group which identifies the kind of substances and articles that are deemed to be compatible. Mandatory field in case of transport of explosive articles or substances.
     */
    #[ORM\ManyToOne(targetEntity: ExplosiveCompatibilityGroupCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ExplosiveCompatibilityGroupCode $explosiveCompatibilityGroupCode = null;

    /**
     * Identifies the hazard class / division identification containing a numeric field separated by a decimal.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $hazardClassificationId = null;

    /**
     * Packing group, If used must reference I, II or III.
     */
    #[ORM\ManyToOne(targetEntity: PackagingDangerLevelCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?PackagingDangerLevelCode $packagingDangerLevelCode = null;

    /**
     * The packing instruction number applicable to the UN number / proper shipping name entry. A three-numeric value which may be preceded by the letter Y.  Mandatory field for air transport (Air).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $packingInstructionNumber = null;

    /**
     * The name used to describe the particular article or substance as shown in the UN Model Regulations Dangerous Goods List.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $properShippingName = null;

    /**
     * For Air Mode: Special Provision may show a single, double or triple digit number preceded by the letter A, against appropriate entries in the List of Dangerous Goods.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $specialProvisionId = null;

    /**
     * This is additional chemical name(s) required for some proper shipping names. When added the technical must be shown in parentheses immediately following the proper shipping name.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $technicalName = null;

    /**
     * Reference identifying the United Nations Dangerous Goods serial number assigned within the UN to substances and articles contained in a list of the dangerous goods most commonly carried. e.g. 1189 - Ethylene glycol monomethyl ether acetate.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $unNumber = null;

    public function getAdditionalHazardClassificationId(): ?string
    {
        return $this->additionalHazardClassificationId;
    }

    public function setAdditionalHazardClassificationId(?string $additionalHazardClassificationId): static
    {
        $this->additionalHazardClassificationId = $additionalHazardClassificationId;

        return $this;
    }

    public function getAuthorizationInformation(): ?string
    {
        return $this->authorizationInformation;
    }

    public function setAuthorizationInformation(?string $authorizationInformation): static
    {
        $this->authorizationInformation = $authorizationInformation;

        return $this;
    }

    public function getDgRadioactiveMaterial(): ?DgProductRadioactive
    {
        return $this->dgRadioactiveMaterial;
    }

    public function setDgRadioactiveMaterial(?DgProductRadioactive $dgRadioactiveMaterial): static
    {
        $this->dgRadioactiveMaterial = $dgRadioactiveMaterial;

        return $this;
    }

    public function getExplosiveCompatibilityGroupCode(): ?ExplosiveCompatibilityGroupCode
    {
        return $this->explosiveCompatibilityGroupCode;
    }

    public function setExplosiveCompatibilityGroupCode(?ExplosiveCompatibilityGroupCode $explosiveCompatibilityGroupCode): static
    {
        $this->explosiveCompatibilityGroupCode = $explosiveCompatibilityGroupCode;

        return $this;
    }

    public function getHazardClassificationId(): ?string
    {
        return $this->hazardClassificationId;
    }

    public function setHazardClassificationId(?string $hazardClassificationId): static
    {
        $this->hazardClassificationId = $hazardClassificationId;

        return $this;
    }

    public function getPackagingDangerLevelCode(): ?PackagingDangerLevelCode
    {
        return $this->packagingDangerLevelCode;
    }

    public function setPackagingDangerLevelCode(?PackagingDangerLevelCode $packagingDangerLevelCode): static
    {
        $this->packagingDangerLevelCode = $packagingDangerLevelCode;

        return $this;
    }

    public function getPackingInstructionNumber(): ?string
    {
        return $this->packingInstructionNumber;
    }

    public function setPackingInstructionNumber(?string $packingInstructionNumber): static
    {
        $this->packingInstructionNumber = $packingInstructionNumber;

        return $this;
    }

    public function getProperShippingName(): ?string
    {
        return $this->properShippingName;
    }

    public function setProperShippingName(?string $properShippingName): static
    {
        $this->properShippingName = $properShippingName;

        return $this;
    }

    public function getSpecialProvisionId(): ?string
    {
        return $this->specialProvisionId;
    }

    public function setSpecialProvisionId(?string $specialProvisionId): static
    {
        $this->specialProvisionId = $specialProvisionId;

        return $this;
    }

    public function getTechnicalName(): ?string
    {
        return $this->technicalName;
    }

    public function setTechnicalName(?string $technicalName): static
    {
        $this->technicalName = $technicalName;

        return $this;
    }

    public function getUnNumber(): ?string
    {
        return $this->unNumber;
    }

    public function setUnNumber(?string $unNumber): static
    {
        $this->unNumber = $unNumber;

        return $this;
    }
}
