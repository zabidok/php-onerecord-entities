<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list containing the possible statuses of a booking
 */
enum BookingStatus: string
{
    case CONFIRMED = 'CONFIRMED';
    case DELETED = 'DELETED';
    case QUEUED = 'QUEUED';
    case REJECTED = 'REJECTED';

    public function label(): string
    {
        return match ($this) {
            self::CONFIRMED => 'CONFIRMED',
            self::DELETED => 'DELETED',
            self::QUEUED => 'QUEUED',
            self::REJECTED => 'REJECTED',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CONFIRMED => 'Used when a booking is confirmed',
            self::DELETED => 'Used when a booking is deleted',
            self::QUEUED => 'Used when a booking or booking option is queued or pending',
            self::REJECTED => 'Used when a booking is rejected',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::CONFIRMED => 'https://onerecord.iata.org/ns/cargo#CONFIRMED',
            self::DELETED => 'https://onerecord.iata.org/ns/cargo#DELETED',
            self::QUEUED => 'https://onerecord.iata.org/ns/cargo#QUEUED',
            self::REJECTED => 'https://onerecord.iata.org/ns/cargo#REJECTED',
        };
    }
}
