<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for Loading subtypes
 */
enum LoadingType: string
{
    case LOADING = 'LOADING';
    case UNLOADING = 'UNLOADING';

    public function label(): string
    {
        return match ($this) {
            self::LOADING => 'LOADING',
            self::UNLOADING => 'UNLOADING',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::LOADING => 'Describes a loading process, for example putting an ULD on an aircraft or a piece in a truck',
            self::UNLOADING => 'Describes an unloading process, for example removing an ULD from an aircraft or a piece from a truck',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::LOADING => 'https://onerecord.iata.org/ns/cargo#LOADING',
            self::UNLOADING => 'https://onerecord.iata.org/ns/cargo#UNLOADING',
        };
    }
}
