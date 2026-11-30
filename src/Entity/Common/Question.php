<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Generated\Common\QuestionBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Question extends QuestionBase
{
}
