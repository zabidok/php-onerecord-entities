<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "SpaceAllocationCode" code list: Restricted code list corresponding to CIMP code list 1.7 Space Allocation Codes.
 */
#[ORM\Entity]
class SpaceAllocationCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CA' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#CA',
        'CN' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#CN',
        'HK' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#HK',
        'HL' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#HL',
        'HN' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#HN',
        'KK' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#KK',
        'LL' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#LL',
        'NA' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#NA',
        'NL' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#NL',
        'NN' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#NN',
        'SS' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#SS',
        'UN' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#UN',
        'UU' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#UU',
        'XX' => 'https://onerecord.iata.org/ns/code-lists/SpaceAllocationCode#XX',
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
