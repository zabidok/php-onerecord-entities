<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "SignatoryRole" code list: Restricted code list indicating the role of the signatory in CITES context.
 */
#[ORM\Entity]
class SignatoryRole implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'APPLICANT' => 'https://onerecord.iata.org/ns/code-lists/SignatoryRole#APPLICANT',
        'EXAMINING_AUTHORITY' => 'https://onerecord.iata.org/ns/code-lists/SignatoryRole#EXAMINING_AUTHORITY',
        'ISSUING_AUTHORITY' => 'https://onerecord.iata.org/ns/code-lists/SignatoryRole#ISSUING_AUTHORITY',
        'MANAGEMENT_AUTHORITY' => 'https://onerecord.iata.org/ns/code-lists/SignatoryRole#MANAGEMENT_AUTHORITY',
        'PERMIT_ISSUER' => 'https://onerecord.iata.org/ns/code-lists/SignatoryRole#PERMIT_ISSUER',
    ];

    #[ORM\Id]
    #[ORM\Column]
    private string $code = '';

    #[ORM\Column]
    private string $label = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * @var list<string>
     */
    #[ORM\Column]
    private array $sameAs = [];

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getIri(): ?string
    {
        return self::memberIris()[$this->code] ?? null;
    }

    /**
     * @return array<array-key, string>
     */
    private static function memberIris(): array
    {
        return self::MEMBER_IRIS;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getSameAs(): array
    {
        return $this->sameAs;
    }

    /**
     * @param list<string> $sameAs
     */
    public function setSameAs(array $sameAs): static
    {
        $this->sameAs = $sameAs;

        return $this;
    }
}
