<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Action;

use Zabidok\OneRecordEntities\Generated\Action\CheckBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`check`')]
class Check extends CheckBase
{
}
