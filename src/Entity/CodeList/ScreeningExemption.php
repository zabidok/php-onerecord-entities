<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ScreeningExemption" code list: Restricted code list corresponding to cXML code list 1.104 Screening Exemptions.
 */
#[ORM\Entity]
class ScreeningExemption implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'BIOM' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#BIOM',
        'DIPL' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#DIPL',
        'LFSM' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#LFSM',
        'MAIL' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#MAIL',
        'NUCL' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#NUCL',
        'SMUS' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#SMUS',
        'TRNS' => 'https://onerecord.iata.org/ns/code-lists/ScreeningExemption#TRNS',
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
