<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list containing the statuses of a booking option
 */
enum BookingOptionStatus: string
{
    case BOOKABLE = 'BOOKABLE';
    case BOOKED = 'BOOKED';
    case EXPIRED = 'EXPIRED';
    case NONBOOKABLE = 'NONBOOKABLE';
    case NOT_BOOKABLE = 'NOT_BOOKABLE';
    case ON_REQUEST = 'ON_REQUEST';
    case QUEUED = 'QUEUED';

    public function label(): string
    {
        return match ($this) {
            self::BOOKABLE => 'BOOKABLE',
            self::BOOKED => 'BOOKED',
            self::EXPIRED => 'EXPIRED',
            self::NONBOOKABLE => 'NONBOOKABLE',
            self::NOT_BOOKABLE => 'NOT_BOOKABLE',
            self::ON_REQUEST => 'ON_REQUEST',
            self::QUEUED => 'QUEUED',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BOOKABLE => 'Used when a booking option (or proposal) is bookable',
            self::BOOKED => 'Used when a booking option proposal is booked',
            self::EXPIRED => 'Used when a booking option proposal is expired',
            self::NONBOOKABLE => 'Used when a booking option is nonbookable',
            self::NOT_BOOKABLE => 'Used when a booking option proposal is not bookable',
            self::ON_REQUEST => 'Used when a booking option proposal is on request',
            self::QUEUED => 'Used when a booking or booking option is queued or pending',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::BOOKABLE => 'https://onerecord.iata.org/ns/cargo#BOOKABLE',
            self::BOOKED => 'https://onerecord.iata.org/ns/cargo#BOOKED',
            self::EXPIRED => 'https://onerecord.iata.org/ns/cargo#EXPIRED',
            self::NONBOOKABLE => 'https://onerecord.iata.org/ns/cargo#NONBOOKABLE',
            self::NOT_BOOKABLE => 'https://onerecord.iata.org/ns/cargo#NOT_BOOKABLE',
            self::ON_REQUEST => 'https://onerecord.iata.org/ns/cargo#ON_REQUEST',
            self::QUEUED => 'https://onerecord.iata.org/ns/cargo#QUEUED',
        };
    }
}
