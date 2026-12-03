<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Embedded object to transmit codes from non-RDF code lists in 1R in a semi-structured way. Code lists may be externally maintained codes (such as HS codes) or carrier-specific codes. If a code is present in RDF-form as Named Individual (like in the 1R core code lists ontology), it suffices to put in its IRI
 */
#[ORM\Entity]
#[ORM\Table(name: 'code_list_element')]
#[ORM\UniqueConstraint(name: 'code_list_element_dtype_code_ref_uniq', columns: ['dtype', 'code', 'code_list_reference'])]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'dtype', type: 'string')]
#[ORM\DiscriminatorMap(['AccountType' => \Zabidok\OneRecordEntities\Entity\Enum\AccountType::class, 'AirportCode' => \Zabidok\OneRecordEntities\Entity\Enum\AirportCode::class, 'ContactDetailType' => \Zabidok\OneRecordEntities\Entity\Enum\ContactDetailType::class, 'ContactRole' => \Zabidok\OneRecordEntities\Entity\Enum\ContactRole::class, 'CountryCode' => \Zabidok\OneRecordEntities\Entity\Enum\CountryCode::class, 'PackageTypeCode' => \Zabidok\OneRecordEntities\Entity\Enum\PackageTypeCode::class, 'SensorType' => \Zabidok\OneRecordEntities\Entity\Enum\SensorType::class])]
abstract class CodeListElement
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Code or short version of a code, for example "CH" for Switzerland when referring to the UN/LOCODE code list.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $code = null;

    /**
     * Description or long version of the code, for example "Switzerland" for Switzerland when referring to the UN/LOCODE code list.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $codeDescription = null;

    /**
     * Integer indicating the level of a code if a codelists is hierarchical, for example HS-Codes.
     */
    #[ORM\Column(nullable: true)]
    private ?int $codeLevel = null;

    /**
     * Official name of the code list without version number when direct reference is not possible, for example "UN/LOCODE" when referring to the UN/LOCODE code list.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $codeListName = null;

    /**
     * URL to access the code list the code is taken from, for example "https://unece.org/trade/cefact/unlocode-code-list-country-and-territory" for UN/LOCODE.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $codeListReference = null;

    /**
     * Version of the code list, for example "223-1" for UN/LOCODE. Used if the property codeListName is used or the version is not apparent from the resource referred to in property codeListReference.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $codeListVersion = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    /**
     * IRI composed as `{codeListReference}#{code}`; null when either part is missing.
     */
    public function getIri(): ?string
    {
        $code = $this->getCode();
        $reference = $this->getCodeListReference();

        if (null === $code || '' === $code || null === $reference || '' === $reference) {
            return null;
        }

        return rtrim($reference, '#').'#'.$code;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getCodeDescription(): ?string
    {
        return $this->codeDescription;
    }

    public function setCodeDescription(?string $codeDescription): static
    {
        $this->codeDescription = $codeDescription;

        return $this;
    }

    public function getCodeLevel(): ?int
    {
        return $this->codeLevel;
    }

    public function setCodeLevel(?int $codeLevel): static
    {
        $this->codeLevel = $codeLevel;

        return $this;
    }

    public function getCodeListName(): ?string
    {
        return $this->codeListName;
    }

    public function setCodeListName(?string $codeListName): static
    {
        $this->codeListName = $codeListName;

        return $this;
    }

    public function getCodeListReference(): ?string
    {
        return $this->codeListReference;
    }

    public function setCodeListReference(?string $codeListReference): static
    {
        $this->codeListReference = $codeListReference;

        return $this;
    }

    public function getCodeListVersion(): ?string
    {
        return $this->codeListVersion;
    }

    public function setCodeListVersion(?string $codeListVersion): static
    {
        $this->codeListVersion = $codeListVersion;

        return $this;
    }
}
