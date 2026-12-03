<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\LiveAnimals;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Company;
use Zabidok\OneRecordEntities\Entity\CodeList\SignatoryRole;
use Zabidok\OneRecordEntities\Entity\CodeList\SignatureTypeCode;
use Doctrine\ORM\Mapping as ORM;

/**
 * Signature details of the Epermit for Live Animals
 */
#[ORM\Entity]
class EpermitSignature extends LogisticsObject
{
    /**
     * Reference to the LiveAnimalsEpermit this Signature applies to.
     */
    #[ORM\ManyToOne(targetEntity: LiveAnimalsEpermit::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LiveAnimalsEpermit $forEpermit = null;

    /**
     * Security Stamp ID.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $securityStampId = null;

    /**
     * Signatory company name.
     */
    #[ORM\ManyToOne(targetEntity: Company::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Company $signatoryCompany = null;

    /**
     * Role of the signatory with regards to the ePermit: Applicant, Permit issuer, Issuing Authority or Examining authority.
     */
    #[ORM\ManyToOne(targetEntity: SignatoryRole::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?SignatoryRole $signatoryRole = null;

    /**
     * Date and time of the signature.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $signatureDate = null;

    /**
     * Signatory signature authentication text.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $signatureStatement = null;

    /**
     * Code specifying a type of government action such as inspection, detention, fumigation, security.
     */
    #[ORM\ManyToOne(targetEntity: SignatureTypeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?SignatureTypeCode $signatureTypeCode = null;

    public function getForEpermit(): ?LiveAnimalsEpermit
    {
        return $this->forEpermit;
    }

    public function setForEpermit(?LiveAnimalsEpermit $forEpermit): static
    {
        $this->forEpermit = $forEpermit;

        return $this;
    }

    public function getSecurityStampId(): ?string
    {
        return $this->securityStampId;
    }

    public function setSecurityStampId(?string $securityStampId): static
    {
        $this->securityStampId = $securityStampId;

        return $this;
    }

    public function getSignatoryCompany(): ?Company
    {
        return $this->signatoryCompany;
    }

    public function setSignatoryCompany(?Company $signatoryCompany): static
    {
        $this->signatoryCompany = $signatoryCompany;

        return $this;
    }

    public function getSignatoryRole(): ?SignatoryRole
    {
        return $this->signatoryRole;
    }

    public function setSignatoryRole(?SignatoryRole $signatoryRole): static
    {
        $this->signatoryRole = $signatoryRole;

        return $this;
    }

    public function getSignatureDate(): ?\DateTimeImmutable
    {
        return $this->signatureDate;
    }

    public function setSignatureDate(?\DateTimeImmutable $signatureDate): static
    {
        $this->signatureDate = $signatureDate;

        return $this;
    }

    public function getSignatureStatement(): ?string
    {
        return $this->signatureStatement;
    }

    public function setSignatureStatement(?string $signatureStatement): static
    {
        $this->signatureStatement = $signatureStatement;

        return $this;
    }

    public function getSignatureTypeCode(): ?SignatureTypeCode
    {
        return $this->signatureTypeCode;
    }

    public function setSignatureTypeCode(?SignatureTypeCode $signatureTypeCode): static
    {
        $this->signatureTypeCode = $signatureTypeCode;

        return $this;
    }
}
