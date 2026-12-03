<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "OtherChargeCode" code list: Restricted code list corresponding to cXML code list 1.2 Other Charge Codes.
 */
#[ORM\Entity]
class OtherChargeCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'AC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#AC',
        'AS' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#AS',
        'AT' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#AT',
        'AW' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#AW',
        'BA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BA',
        'BB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BB',
        'BC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BC',
        'BE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BE',
        'BF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BF',
        'BH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BH',
        'BI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BI',
        'BL' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BL',
        'BM' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BM',
        'BR' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#BR',
        'CA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CA',
        'CB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CB',
        'CC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CC',
        'CD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CD',
        'CE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CE',
        'CF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CF',
        'CG' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CG',
        'CH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CH',
        'CI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CI',
        'CJ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#CJ',
        'DB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DB',
        'DC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DC',
        'DD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DD',
        'DF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DF',
        'DG' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DG',
        'DH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DH',
        'DI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DI',
        'DJ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DJ',
        'DK' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DK',
        'DV' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#DV',
        'EA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#EA',
        'FA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FA',
        'FB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FB',
        'FC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FC',
        'FD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FD',
        'FE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FE',
        'FF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FF',
        'FI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#FI',
        'GA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#GA',
        'GT' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#GT',
        'HB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#HB',
        'HR' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#HR',
        'IA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#IA',
        'IN' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#IN',
        'JA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#JA',
        'KA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#KA',
        'KB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#KB',
        'LA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LA',
        'LC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LC',
        'LE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LE',
        'LF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LF',
        'LG' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LG',
        'LH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LH',
        'LI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LI',
        'LJ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#LJ',
        'MA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MA',
        'MB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MB',
        'MC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MC',
        'MD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MD',
        'ME' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ME',
        'MF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MF',
        'MG' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MG',
        'MH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MH',
        'MI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MI',
        'MJ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MJ',
        'MK' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MK',
        'ML' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ML',
        'MM' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MM',
        'MN' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MN',
        'MO' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MO',
        'MP' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MP',
        'MQ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MQ',
        'MR' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MR',
        'MS' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MS',
        'MT' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MT',
        'MU' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MU',
        'MV' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MV',
        'MW' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MW',
        'MX' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MX',
        'MY' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MY',
        'MZ' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#MZ',
        'NS' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#NS',
        'PA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#PA',
        'PB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#PB',
        'PK' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#PK',
        'PU' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#PU',
        'RA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#RA',
        'RB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#RB',
        'RC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#RC',
        'RD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#RD',
        'RF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#RF',
        'SA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SA',
        'SB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SB',
        'SC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SC',
        'SD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SD',
        'SE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SE',
        'SF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SF',
        'SI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SI',
        'SO' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SO',
        'SP' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SP',
        'SR' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SR',
        'SS' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SS',
        'ST' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ST',
        'SU' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#SU',
        'TA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TA',
        'TB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TB',
        'TC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TC',
        'TD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TD',
        'TE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TE',
        'TI' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TI',
        'TR' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TR',
        'TV' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TV',
        'TX' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#TX',
        'UB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UB',
        'UC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UC',
        'UD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UD',
        'UE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UE',
        'UF' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UF',
        'UG' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UG',
        'UH' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#UH',
        'VA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#VA',
        'VB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#VB',
        'VC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#VC',
        'WA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#WA',
        'XB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#XB',
        'XC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#XC',
        'XD' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#XD',
        'XE' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#XE',
        'ZA' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ZA',
        'ZB' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ZB',
        'ZC' => 'https://onerecord.iata.org/ns/code-lists/OtherChargeCode#ZC',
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
