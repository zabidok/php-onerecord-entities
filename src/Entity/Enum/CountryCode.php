<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * ISO 3166-1 alpha-2 country codes with their English short names; a project-owned open list.
 */
#[ORM\Entity]
class CountryCode extends CodeListElement
{
}
