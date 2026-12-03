<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * Open code list for types of contact details
 */
#[ORM\Entity]
class ContactDetailType extends CodeListElement
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'ALTERNATE_EMAIL_ADDRESS' => 'https://onerecord.iata.org/ns/cargo#ALTERNATE_EMAIL_ADDRESS',
        'ALTERNATE_PHONE_NUMBER' => 'https://onerecord.iata.org/ns/cargo#ALTERNATE_PHONE_NUMBER',
        'EMAIL_ADDRESS' => 'https://onerecord.iata.org/ns/cargo#EMAIL_ADDRESS',
        'FAX_NUMBER' => 'https://onerecord.iata.org/ns/cargo#FAX_NUMBER',
        'PHONE_NUMBER' => 'https://onerecord.iata.org/ns/cargo#PHONE_NUMBER',
        'TELEX' => 'https://onerecord.iata.org/ns/cargo#TELEX',
        'WEBSITE' => 'https://onerecord.iata.org/ns/cargo#WEBSITE',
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
