<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\Embedded\CurrencyValue;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Insurance details
 */
#[ORM\Entity]
class Insurance extends LogisticsObject
{
    /**
     * Party covering the insurance.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $coveringOrganization = null;

    /**
     * Insured amount - amount covered by the insurance policy.
     */
    #[ORM\ManyToOne(targetEntity: CurrencyValue::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?CurrencyValue $insuredAmount = null;

    /**
     * Reference to the shipments insured.
     *
     * @var Collection<int, Shipment>
     */
    #[ORM\ManyToMany(targetEntity: Shipment::class)]
    #[ORM\JoinTable(name: 'insurance_insured_shipments')]
    #[ORM\JoinColumn(name: 'insurance_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'shipment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $insuredShipments;

    public function __construct()
    {
        parent::__construct();
        $this->insuredShipments = new ArrayCollection();
    }

    public function getCoveringOrganization(): ?Organization
    {
        return $this->coveringOrganization;
    }

    public function setCoveringOrganization(?Organization $coveringOrganization): static
    {
        $this->coveringOrganization = $coveringOrganization;

        return $this;
    }

    public function getInsuredAmount(): ?CurrencyValue
    {
        return $this->insuredAmount;
    }

    public function setInsuredAmount(?CurrencyValue $insuredAmount): static
    {
        $this->insuredAmount = $insuredAmount;

        return $this;
    }

    /**
     * @return Collection<int, Shipment>
     */
    public function getInsuredShipments(): Collection
    {
        return $this->insuredShipments;
    }

    public function addInsuredShipment(Shipment $insuredShipment): static
    {
        if (!$this->insuredShipments->contains($insuredShipment)) {
            $this->insuredShipments->add($insuredShipment);
        }

        return $this;
    }

    public function removeInsuredShipment(Shipment $insuredShipment): static
    {
        if ($this->insuredShipments->removeElement($insuredShipment) && $this->insuredShipments->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('insuredShipments');
        }

        return $this;
    }
}
