<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ChargeCode" code list: Restricted code list corresponding to cXML code list 1.1 Charge Codes.
 */
#[ORM\Entity]
class ChargeCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CA' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CA',
        'CB' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CB',
        'CC' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CC',
        'CE' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CE',
        'CG' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CG',
        'CH' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CH',
        'CM' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CM',
        'CP' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CP',
        'CX' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CX',
        'CZ' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#CZ',
        'NC' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NC',
        'NG' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NG',
        'NP' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NP',
        'NT' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NT',
        'NX' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NX',
        'NZ' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#NZ',
        'PC' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PC',
        'PD' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PD',
        'PE' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PE',
        'PF' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PF',
        'PG' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PG',
        'PH' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PH',
        'PP' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PP',
        'PX' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PX',
        'PZ' => 'https://onerecord.iata.org/ns/code-lists/ChargeCode#PZ',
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
