<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * Open code list for sensor types
 */
#[ORM\Entity]
class SensorType extends CodeListElement
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'ACCELEROMETER' => 'https://onerecord.iata.org/ns/cargo#ACCELEROMETER',
        'GEOLOCATION' => 'https://onerecord.iata.org/ns/cargo#GEOLOCATION',
        'HUMIDITY' => 'https://onerecord.iata.org/ns/cargo#HUMIDITY',
        'LIGHT' => 'https://onerecord.iata.org/ns/cargo#LIGHT',
        'PRESSURE' => 'https://onerecord.iata.org/ns/cargo#PRESSURE',
        'THERMOMETER' => 'https://onerecord.iata.org/ns/cargo#THERMOMETER',
        'TILT' => 'https://onerecord.iata.org/ns/cargo#TILT',
        'VIBRATION' => 'https://onerecord.iata.org/ns/cargo#VIBRATION',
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
