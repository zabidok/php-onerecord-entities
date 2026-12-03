<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Event;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Agent\Organization;
use Zabidok\OneRecordEntities\Entity\Common\ExternalReference;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Generated\Enum\EventTimeType;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Event details
 */
#[ORM\Entity]
#[ORM\Table(name: 'logistics_event')]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'dtype', type: 'string')]
#[ORM\DiscriminatorMap(['LogisticsEvent' => LogisticsEvent::class, 'StatusUpdateEvent' => StatusUpdateEvent::class])]
class LogisticsEvent implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * DateTime at which the LogisticsEvent was posted.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $creationDate = null;

    /**
     * Movement or milestone code. Can hold a named individual of the StatusCode core code list (corresponding to cXML code list 1.18), but can also be referring to different code lists.
     */
    #[ORM\Column(nullable: true)]
    private ?string $eventCode = null;

    /**
     * Date and time of the event.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $eventDate = null;

    /**
     * Refers to the URI of the linked object(s).
     *
     * @var Collection<int, LogisticsObject>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsObject::class)]
    #[ORM\JoinTable(name: 'logistics_event_event_for')]
    #[ORM\JoinColumn(name: 'logistics_event_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $eventFor;

    /**
     * Location of event.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $eventLocation = null;

    /**
     * If no EventCode provided, event name - e.g. Security clearance.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $eventName = null;

    /**
     * Indicates type of event e.g.  Scheduled, Estimated, Actual.
     */
    #[ORM\Column(enumType: EventTimeType::class, nullable: true)]
    private ?EventTimeType $eventTimeType = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ExternalReference>
     */
    #[ORM\ManyToMany(targetEntity: ExternalReference::class)]
    #[ORM\JoinTable(name: 'logistics_event_external_references')]
    #[ORM\JoinColumn(name: 'logistics_event_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'external_reference_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $externalReferences;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_event_involved_parties')]
    #[ORM\JoinColumn(name: 'logistics_event_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Boolean indicating that the LogisticsEvent is only applicable for parts of the LogisticObject it was recorded for, for example for some Pieces of a Shipment.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $partialEventIndicator = null;

    /**
     * Reference to the Actor recording the LogisticsEvent.
     */
    #[ORM\ManyToOne(targetEntity: Actor::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Actor $recordingActor = null;

    /**
     * Organization recording the LogisticsEvent.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $recordingOrganization = null;

    /**
     * Relational collections explicitly set to `[]`; a non-empty collection is never read from here.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $explicitlyEmptyCollections = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->eventFor = new ArrayCollection();
        $this->externalReferences = new ArrayCollection();
        $this->involvedParties = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getCreationDate(): ?\DateTimeImmutable
    {
        return $this->creationDate;
    }

    public function setCreationDate(?\DateTimeImmutable $creationDate): static
    {
        $this->creationDate = $creationDate;

        return $this;
    }

    public function getEventCode(): ?string
    {
        return $this->eventCode;
    }

    public function setEventCode(?string $eventCode): static
    {
        $this->eventCode = $eventCode;

        return $this;
    }

    public function getEventDate(): ?\DateTimeImmutable
    {
        return $this->eventDate;
    }

    public function setEventDate(?\DateTimeImmutable $eventDate): static
    {
        $this->eventDate = $eventDate;

        return $this;
    }

    /**
     * @return Collection<int, LogisticsObject>
     */
    public function getEventFor(): Collection
    {
        return $this->eventFor;
    }

    public function addEventFor(LogisticsObject $eventFor): static
    {
        if (!$this->eventFor->contains($eventFor)) {
            $this->eventFor->add($eventFor);
        }

        return $this;
    }

    public function removeEventFor(LogisticsObject $eventFor): static
    {
        if ($this->eventFor->removeElement($eventFor) && $this->eventFor->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('eventFor');
        }

        return $this;
    }

    public function getEventLocation(): ?Location
    {
        return $this->eventLocation;
    }

    public function setEventLocation(?Location $eventLocation): static
    {
        $this->eventLocation = $eventLocation;

        return $this;
    }

    public function getEventName(): ?string
    {
        return $this->eventName;
    }

    public function setEventName(?string $eventName): static
    {
        $this->eventName = $eventName;

        return $this;
    }

    public function getEventTimeType(): ?EventTimeType
    {
        return $this->eventTimeType;
    }

    public function setEventTimeType(?EventTimeType $eventTimeType): static
    {
        $this->eventTimeType = $eventTimeType;

        return $this;
    }

    /**
     * @return Collection<int, ExternalReference>
     */
    public function getExternalReferences(): Collection
    {
        return $this->externalReferences;
    }

    public function addExternalReference(ExternalReference $externalReference): static
    {
        if (!$this->externalReferences->contains($externalReference)) {
            $this->externalReferences->add($externalReference);
        }

        return $this;
    }

    public function removeExternalReference(ExternalReference $externalReference): static
    {
        if ($this->externalReferences->removeElement($externalReference) && $this->externalReferences->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('externalReferences');
        }

        return $this;
    }

    /**
     * @return Collection<int, Party>
     */
    public function getInvolvedParties(): Collection
    {
        return $this->involvedParties;
    }

    public function addInvolvedParty(Party $involvedParty): static
    {
        if (!$this->involvedParties->contains($involvedParty)) {
            $this->involvedParties->add($involvedParty);
        }

        return $this;
    }

    public function removeInvolvedParty(Party $involvedParty): static
    {
        if ($this->involvedParties->removeElement($involvedParty) && $this->involvedParties->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('involvedParties');
        }

        return $this;
    }

    public function isPartialEventIndicator(): ?bool
    {
        return $this->partialEventIndicator;
    }

    public function setPartialEventIndicator(?bool $partialEventIndicator): static
    {
        $this->partialEventIndicator = $partialEventIndicator;

        return $this;
    }

    public function getRecordingActor(): ?Actor
    {
        return $this->recordingActor;
    }

    public function setRecordingActor(?Actor $recordingActor): static
    {
        $this->recordingActor = $recordingActor;

        return $this;
    }

    public function getRecordingOrganization(): ?Organization
    {
        return $this->recordingOrganization;
    }

    public function setRecordingOrganization(?Organization $recordingOrganization): static
    {
        $this->recordingOrganization = $recordingOrganization;

        return $this;
    }

    public function isCollectionExplicitlyEmpty(string $propertyName): bool
    {
        return \in_array($propertyName, $this->explicitlyEmptyCollections ?? [], true);
    }

    public function markCollectionExplicitlyEmpty(string $propertyName): static
    {
        if (!$this->isCollectionExplicitlyEmpty($propertyName)) {
            $this->explicitlyEmptyCollections = [...($this->explicitlyEmptyCollections ?? []), $propertyName];
        }

        return $this;
    }

    public function clearCollectionExplicitlyEmpty(string $propertyName): static
    {
        $remaining = array_values(array_filter(
            $this->explicitlyEmptyCollections ?? [],
            static fn (string $name): bool => $name !== $propertyName,
        ));
        $this->explicitlyEmptyCollections = [] === $remaining ? null : $remaining;

        return $this;
    }
}
