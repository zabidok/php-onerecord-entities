<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "SpecialHandlingCode" code list: Open code list corresponding to cXML code lists 1.16 Special Handling Codes, 1.14 Dangerous Goods Codes and 1.103 Security Statuses. Note that the codes from 1.14 and 1.103 have different IRI prefixes.
 */
#[ORM\Entity]
class SpecialHandlingCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'ACT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ACT',
        'AOG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#AOG',
        'ATT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ATT',
        'AVI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#AVI',
        'BIG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#BIG',
        'BUP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#BUP',
        'CAO' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#CAO',
        'CAT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#CAT',
        'CIC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#CIC',
        'COL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#COL',
        'COM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#COM',
        'CRT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#CRT',
        'DIP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#DIP',
        'EAP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EAP',
        'EAT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EAT',
        'EAW' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EAW',
        'EBI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EBI',
        'EBM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EBM',
        'ECC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ECC',
        'ECP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ECP',
        'ELI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ELI',
        'ELM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ELM',
        'EMD' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#EMD',
        'ERT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ERT',
        'FIL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#FIL',
        'FRI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#FRI',
        'FRO' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#FRO',
        'GOH' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#GOH',
        'HEA' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#HEA',
        'HEG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#HEG',
        'HUM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#HUM',
        'ICE' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ICE',
        'LHO' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#LHO',
        'LIC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#LIC',
        'MAG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#MAG',
        'MAL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#MAL',
        'MUW' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#MUW',
        'NSC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#NSC',
        'NST' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#NST',
        'NWP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#NWP',
        'OBX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#OBX',
        'OHG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#OHG',
        'PAC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PAC',
        'PEA' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PEA',
        'PEB' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PEB',
        'PEF' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PEF',
        'PEM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PEM',
        'PEP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PEP',
        'PER' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PER',
        'PES' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PES',
        'PHY' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PHY',
        'PIL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PIL',
        'PIP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#PIP',
        'QRT' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#QRT',
        'RAC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RAC',
        'RBI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RBI',
        'RBM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RBM',
        'RCL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RCL',
        'RCM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RCM',
        'RCX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RCX',
        'RDS' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RDS',
        'REQ' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#REQ',
        'REX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#REX',
        'RFG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RFG',
        'RFL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RFL',
        'RFS' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RFS',
        'RFW' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RFW',
        'RGX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RGX',
        'RIS' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RIS',
        'RLI' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RLI',
        'RLM' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RLM',
        'RMD' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RMD',
        'RNG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RNG',
        'ROP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ROP',
        'ROX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#ROX',
        'RPB' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RPB',
        'RPG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RPG',
        'RRE' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RRE',
        'RRW' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RRW',
        'RRY' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RRY',
        'RSB' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RSB',
        'RSC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RSC',
        'RXB' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXB',
        'RXC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXC',
        'RXD' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXD',
        'RXE' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXE',
        'RXG' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXG',
        'RXS' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#RXS',
        'SCO' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SCO',
        'SHL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SHL',
        'SHR' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SHR',
        'SPF' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SPF',
        'SPX' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SPX',
        'SUR' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SUR',
        'SWP' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#SWP',
        'VAL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#VAL',
        'VIC' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#VIC',
        'VOL' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#VOL',
        'VUN' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#VUN',
        'WET' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#WET',
        'XPS' => 'https://onerecord.iata.org/ns/code-lists/SpecialHandlingCode#XPS',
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
