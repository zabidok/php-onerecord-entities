<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Generated\Embedded\PieceGroupBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\MappedSuperclass]
abstract class PieceGroup extends PieceGroupBase
{
}
