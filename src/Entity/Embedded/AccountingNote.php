<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Generated\Embedded\AccountingNoteBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AccountingNote extends AccountingNoteBase
{
}
