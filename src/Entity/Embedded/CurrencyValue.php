<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Generated\Embedded\CurrencyValueBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class CurrencyValue extends CurrencyValueBase
{
}
