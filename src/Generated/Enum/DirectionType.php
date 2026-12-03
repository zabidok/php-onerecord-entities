<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for the direction of a MovementTime
 */
enum DirectionType: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
    case UNPLANNED_STOP = 'UNPLANNED_STOP';

    public function label(): string
    {
        return match ($this) {
            self::INBOUND => 'INBOUND',
            self::OUTBOUND => 'OUTBOUND',
            self::UNPLANNED_STOP => 'UNPLANNED_STOP',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::INBOUND => 'Indicates the described direction in a movement time as inbound',
            self::OUTBOUND => 'Indicates the described direction in a movement time as outbound',
            self::UNPLANNED_STOP => 'Indicates the that the movement time describes an unplanned stop',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::INBOUND => 'https://onerecord.iata.org/ns/cargo#INBOUND',
            self::OUTBOUND => 'https://onerecord.iata.org/ns/cargo#OUTBOUND',
            self::UNPLANNED_STOP => 'https://onerecord.iata.org/ns/cargo#UNPLANNED_STOP',
        };
    }
}
