<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * Open code list for Account types
 */
#[ORM\Entity]
class AccountType extends CodeListElement
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CONSIGNEE' => 'https://onerecord.iata.org/ns/cargo#CONSIGNEE',
        'CONSIGNOR' => 'https://onerecord.iata.org/ns/cargo#CONSIGNOR',
        'FF' => 'https://onerecord.iata.org/ns/cargo#FF',
    ];

    public function getIri(): ?string
    {
        $code = $this->getCode();
        if (null === $code) {
            return null;
        }

        if (null !== $this->getCodeListReference()) {
            return parent::getIri();
        }

        return self::memberIris()[$code] ?? parent::getIri();
    }

    /**
     * @return array<array-key, string>
     */
    private static function memberIris(): array
    {
        return self::MEMBER_IRIS;
    }
}
