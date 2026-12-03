<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "AircraftPossibilityCode" code list: Restricted code list corresponding to cXML code list 1.46 Aircraft Possibility Codes.
 */
#[ORM\Entity]
class AircraftPossibilityCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'BBF' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#BBF',
        'BBQ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#BBQ',
        'BBV' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#BBV',
        'LLF' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LLF',
        'LLJ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LLJ',
        'LLQ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LLQ',
        'LLV' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LLV',
        'LPF' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LPF',
        'LPJ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LPJ',
        'LPQ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LPQ',
        'LPV' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#LPV',
        'PPF' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#PPF',
        'PPJ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#PPJ',
        'PPQ' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#PPQ',
        'PPV' => 'https://onerecord.iata.org/ns/code-lists/AircraftPossibilityCode#PPV',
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
