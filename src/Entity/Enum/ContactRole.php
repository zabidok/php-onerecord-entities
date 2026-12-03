<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * Open code list for roles of a contact
 */
#[ORM\Entity]
class ContactRole extends CodeListElement
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CUSTOMER_CONTACT' => 'https://onerecord.iata.org/ns/cargo#CUSTOMER_CONTACT',
        'CUSTOMS_CONTACT' => 'https://onerecord.iata.org/ns/cargo#CUSTOMS_CONTACT',
        'EMERGENCY_CONTACT' => 'https://onerecord.iata.org/ns/cargo#EMERGENCY_CONTACT',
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
