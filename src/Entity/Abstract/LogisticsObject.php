<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Generated\Abstract\LogisticsObjectBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\MappedSuperclass]
abstract class LogisticsObject extends LogisticsObjectBase
{
}
