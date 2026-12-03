<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Event;

use Zabidok\OneRecordEntities\Entity\Activity\TransportMovement;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dedicated event for transmitting status update information on shipment level for transition period
 *
 * Narrowed by the ontology, inherited as declared:
 * StatusUpdateEvent restricts eventCode to StatusCode; the field stays on LogisticsEvent, which declares CodeListElement.
 * StatusUpdateEvent restricts eventFor to Shipment; the field stays on LogisticsEvent, which declares LogisticsObject.
 */
#[ORM\Entity]
class StatusUpdateEvent extends LogisticsEvent
{
    /**
     * Reference to the organization that was notified as part of a status update event.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $notifiedOrganization = null;

    /**
     * Integer holding the recorded piece count of a status update event. Mandatory if the status update event is partial.
     */
    #[ORM\Column(nullable: true)]
    private ?int $recordedPieceCount = null;

    /**
     * Information about the recorded volume of a status update event.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $recordedVolume = null;

    /**
     * Information of the recorded weight of a status update event.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $recordedWeight = null;

    /**
     * Reference to the organization the shipment was transferred from in a status update event.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $transferredFrom = null;

    /**
     * Reference to the organization the shipment was transferred to in a status update event.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $transferredTo = null;

    /**
     * Reference to the transport movement a status update event refers to.
     */
    #[ORM\ManyToOne(targetEntity: TransportMovement::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportMovement $transportMovementReference = null;

    public function getNotifiedOrganization(): ?Organization
    {
        return $this->notifiedOrganization;
    }

    public function setNotifiedOrganization(?Organization $notifiedOrganization): static
    {
        $this->notifiedOrganization = $notifiedOrganization;

        return $this;
    }

    public function getRecordedPieceCount(): ?int
    {
        return $this->recordedPieceCount;
    }

    public function setRecordedPieceCount(?int $recordedPieceCount): static
    {
        $this->recordedPieceCount = $recordedPieceCount;

        return $this;
    }

    public function getRecordedVolume(): ?Value
    {
        return $this->recordedVolume;
    }

    public function setRecordedVolume(?Value $recordedVolume): static
    {
        $this->recordedVolume = $recordedVolume;

        return $this;
    }

    public function getRecordedWeight(): ?Value
    {
        return $this->recordedWeight;
    }

    public function setRecordedWeight(?Value $recordedWeight): static
    {
        $this->recordedWeight = $recordedWeight;

        return $this;
    }

    public function getTransferredFrom(): ?Organization
    {
        return $this->transferredFrom;
    }

    public function setTransferredFrom(?Organization $transferredFrom): static
    {
        $this->transferredFrom = $transferredFrom;

        return $this;
    }

    public function getTransferredTo(): ?Organization
    {
        return $this->transferredTo;
    }

    public function setTransferredTo(?Organization $transferredTo): static
    {
        $this->transferredTo = $transferredTo;

        return $this;
    }

    public function getTransportMovementReference(): ?TransportMovement
    {
        return $this->transportMovementReference;
    }

    public function setTransportMovementReference(?TransportMovement $transportMovementReference): static
    {
        $this->transportMovementReference = $transportMovementReference;

        return $this;
    }
}
