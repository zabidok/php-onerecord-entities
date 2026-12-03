<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Open code list for transport modes
 */
enum ModeQualifier: string
{
    case MAIN_CARRIAGE = 'MAIN_CARRIAGE';
    case ON_CARRIAGE = 'ON_CARRIAGE';
    case PRE_CARRIAGE = 'PRE_CARRIAGE';

    public function label(): string
    {
        return match ($this) {
            self::MAIN_CARRIAGE => 'MAIN_CARRIAGE',
            self::ON_CARRIAGE => 'ON_CARRIAGE',
            self::PRE_CARRIAGE => 'PRE_CARRIAGE',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::MAIN_CARRIAGE => 'Indicates the mode qualifier as main carriage',
            self::ON_CARRIAGE => 'Indicates the mode qualifier as on carriage',
            self::PRE_CARRIAGE => 'Indicates the mode qualifier as pre carriage',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::MAIN_CARRIAGE => 'https://onerecord.iata.org/ns/cargo#MAIN_CARRIAGE',
            self::ON_CARRIAGE => 'https://onerecord.iata.org/ns/cargo#ON_CARRIAGE',
            self::PRE_CARRIAGE => 'https://onerecord.iata.org/ns/cargo#PRE_CARRIAGE',
        };
    }
}
