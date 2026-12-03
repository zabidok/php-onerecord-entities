<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Service;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsService;
use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Entity\Core\Waybill;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Generic handling service for non main carriage activities
 */
#[ORM\Entity]
class HandlingService extends LogisticsService
{
    /**
     * Reference to the physical objects this Handling Service is performed on. To be used if a Service is performed for a Location, TransportMeans, ULD or specific Piece or set of.
     *
     * @var Collection<int, PhysicalLogisticsObject>
     */
    #[ORM\ManyToMany(targetEntity: PhysicalLogisticsObject::class)]
    #[ORM\JoinTable(name: 'handling_service_handling_service_for')]
    #[ORM\JoinColumn(name: 'handling_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $handlingServiceFor;

    /**
     * Reference to the Waybills this service is to be performed for. To be used if a service is to be performed for a specific shipment or set of.
     *
     * @var Collection<int, Waybill>
     */
    #[ORM\ManyToMany(targetEntity: Waybill::class)]
    #[ORM\JoinTable(name: 'handling_service_service_for_waybills')]
    #[ORM\JoinColumn(name: 'handling_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'waybill_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $serviceForWaybills;

    /**
     * Reference to the Party providing the service.
     */
    #[ORM\ManyToOne(targetEntity: Party::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Party $serviceProvider = null;

    /**
     * Reference to the Party requesting the service.
     */
    #[ORM\ManyToOne(targetEntity: Party::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Party $serviceRequestor = null;

    public function __construct()
    {
        parent::__construct();
        $this->handlingServiceFor = new ArrayCollection();
        $this->serviceForWaybills = new ArrayCollection();
    }

    /**
     * @return Collection<int, PhysicalLogisticsObject>
     */
    public function getHandlingServiceFor(): Collection
    {
        return $this->handlingServiceFor;
    }

    public function addHandlingServiceFor(PhysicalLogisticsObject $handlingServiceFor): static
    {
        if (!$this->handlingServiceFor->contains($handlingServiceFor)) {
            $this->handlingServiceFor->add($handlingServiceFor);
        }

        return $this;
    }

    public function removeHandlingServiceFor(PhysicalLogisticsObject $handlingServiceFor): static
    {
        if ($this->handlingServiceFor->removeElement($handlingServiceFor) && $this->handlingServiceFor->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('handlingServiceFor');
        }

        return $this;
    }

    /**
     * @return Collection<int, Waybill>
     */
    public function getServiceForWaybills(): Collection
    {
        return $this->serviceForWaybills;
    }

    public function addServiceForWaybill(Waybill $serviceForWaybill): static
    {
        if (!$this->serviceForWaybills->contains($serviceForWaybill)) {
            $this->serviceForWaybills->add($serviceForWaybill);
        }

        return $this;
    }

    public function removeServiceForWaybill(Waybill $serviceForWaybill): static
    {
        if ($this->serviceForWaybills->removeElement($serviceForWaybill) && $this->serviceForWaybills->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('serviceForWaybills');
        }

        return $this;
    }

    public function getServiceProvider(): ?Party
    {
        return $this->serviceProvider;
    }

    public function setServiceProvider(?Party $serviceProvider): static
    {
        $this->serviceProvider = $serviceProvider;

        return $this;
    }

    public function getServiceRequestor(): ?Party
    {
        return $this->serviceRequestor;
    }

    public function setServiceRequestor(?Party $serviceRequestor): static
    {
        $this->serviceRequestor = $serviceRequestor;

        return $this;
    }
}
