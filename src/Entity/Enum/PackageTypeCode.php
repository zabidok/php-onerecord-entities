<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * UN/ECE Recommendation 21 package type codes (Annex V, packaging types, and Annex VI, packaging types for dangerous goods), 405 codes, for cargo:PackagingType.typeCode and cargo:PieceDg.overpackTypeCode. Source: github.com/uncefact/vocabulary-outputs, file _data/packagetypecodelist.json, commit 51768f9c41be13673bc6d555c8c21c79d9e481a0 (2024-07-29), UN/CEFACT Buy-Ship-Pay vocabulary v22A; member description = the source's rdfs:comment (no value exceeds the 255-char codeDescription column).
 */
#[ORM\Entity]
class PackageTypeCode extends CodeListElement
{
}
