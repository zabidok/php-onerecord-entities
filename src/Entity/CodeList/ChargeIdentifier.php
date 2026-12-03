<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ChargeIdentifier" code list: Restricted code list corresponding to cXML code list 1.33 Charge Identifiers.
 */
#[ORM\Entity]
class ChargeIdentifier implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CN' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#CN',
        'CO' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#CO',
        'CT' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#CT',
        'IN' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#IN',
        'NI' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#NI',
        'OA' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#OA',
        'OC' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#OC',
        'SI' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#SI',
        'TX' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#TX',
        'VC' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#VC',
        'WT' => 'https://onerecord.iata.org/ns/code-lists/ChargeIdentifier#WT',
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
