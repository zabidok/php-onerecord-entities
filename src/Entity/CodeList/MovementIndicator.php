<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "MovementIndicator" code list: NOT FINAL YET - Open code list corresponding to cXML code list 1.92 Movement Indicators.
 */
#[ORM\Entity]
class MovementIndicator implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'AA' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AA',
        'AB' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AB',
        'AD' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AD',
        'AG' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AG',
        'AH' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AH',
        'AK' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AK',
        'AL' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AL',
        'AO' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AO',
        'AR' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#AR',
        'CN' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#CN',
        'DA' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#DA',
        'DL' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#DL',
        'DV' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#DV',
        'EA' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#EA',
        'EB' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#EB',
        'ED' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#ED',
        'EK' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#EK',
        'EL' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#EL',
        'EO' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#EO',
        'ER' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#ER',
        'FR' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#FR',
        'NI' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#NI',
        'PA' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#PA',
        'RR' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#RR',
        'SA' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SA',
        'SD' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SD',
        'SK' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SK',
        'SL' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SL',
        'SR' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SR',
        'SS' => 'https://onerecord.iata.org/ns/code-lists/MovementIndicator#SS',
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
