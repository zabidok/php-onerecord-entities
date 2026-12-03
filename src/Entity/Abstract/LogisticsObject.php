<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Entity\Action\Check;
use Zabidok\OneRecordEntities\Entity\Common\ExternalReference;
use Zabidok\OneRecordEntities\Entity\Event\LogisticsEvent;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Logistics Object parent class, containing all common properties for logistics objects.
 */
#[ORM\Entity]
#[ORM\Table(name: 'logistics_object')]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'dtype', type: 'string')]
#[ORM\DiscriminatorMap(['Actor' => \Zabidok\OneRecordEntities\Entity\Agent\Actor::class, 'Answer' => \Zabidok\OneRecordEntities\Entity\Common\Answer::class, 'BillingDetails' => \Zabidok\OneRecordEntities\Entity\BillingSettlement\BillingDetails::class, 'Booking' => \Zabidok\OneRecordEntities\Entity\Service\Booking::class, 'BookingOption' => \Zabidok\OneRecordEntities\Entity\Distribution\BookingOption::class, 'BookingOptionRequest' => \Zabidok\OneRecordEntities\Entity\Distribution\BookingOptionRequest::class, 'BookingRequest' => \Zabidok\OneRecordEntities\Entity\Distribution\BookingRequest::class, 'BookingShipment' => \Zabidok\OneRecordEntities\Entity\Distribution\BookingShipment::class, 'CO2Emissions' => \Zabidok\OneRecordEntities\Entity\Core\CO2Emissions::class, 'Carrier' => \Zabidok\OneRecordEntities\Entity\Agent\Carrier::class, 'Check' => Check::class, 'CheckTemplate' => \Zabidok\OneRecordEntities\Entity\Common\CheckTemplate::class, 'CheckTotalResult' => \Zabidok\OneRecordEntities\Entity\Common\CheckTotalResult::class, 'Company' => \Zabidok\OneRecordEntities\Entity\Agent\Company::class, 'Composing' => \Zabidok\OneRecordEntities\Entity\Action\Composing::class, 'CustomsInformation' => \Zabidok\OneRecordEntities\Entity\Core\CustomsInformation::class, 'DgDeclaration' => \Zabidok\OneRecordEntities\Entity\DG\DgDeclaration::class, 'DgProductRadioactive' => \Zabidok\OneRecordEntities\Entity\DG\DgProductRadioactive::class, 'DgRadioactiveIsotope' => \Zabidok\OneRecordEntities\Entity\DG\DgRadioactiveIsotope::class, 'EpermitConsignment' => \Zabidok\OneRecordEntities\Entity\LiveAnimals\EpermitConsignment::class, 'EpermitSignature' => \Zabidok\OneRecordEntities\Entity\LiveAnimals\EpermitSignature::class, 'ExternalReference' => ExternalReference::class, 'HandlingService' => \Zabidok\OneRecordEntities\Entity\Service\HandlingService::class, 'Insurance' => \Zabidok\OneRecordEntities\Entity\Core\Insurance::class, 'IotDevice' => \Zabidok\OneRecordEntities\Entity\Common\IotDevice::class, 'Item' => \Zabidok\OneRecordEntities\Entity\Core\Item::class, 'ItemDg' => \Zabidok\OneRecordEntities\Entity\DG\ItemDg::class, 'LiveAnimalsEpermit' => \Zabidok\OneRecordEntities\Entity\LiveAnimals\LiveAnimalsEpermit::class, 'Loading' => \Zabidok\OneRecordEntities\Entity\Action\Loading::class, 'LoadingMaterial' => \Zabidok\OneRecordEntities\Entity\Common\LoadingMaterial::class, 'LoadingUnit' => \Zabidok\OneRecordEntities\Entity\Common\LoadingUnit::class, 'Location' => \Zabidok\OneRecordEntities\Entity\Common\Location::class, 'LogisticsAction' => LogisticsAction::class, 'LogisticsActivity' => LogisticsActivity::class, 'LogisticsAgent' => LogisticsAgent::class, 'LogisticsService' => LogisticsService::class, 'NonHumanActor' => \Zabidok\OneRecordEntities\Entity\Agent\NonHumanActor::class, 'Organization' => \Zabidok\OneRecordEntities\Entity\Agent\Organization::class, 'PackagingType' => \Zabidok\OneRecordEntities\Entity\Core\PackagingType::class, 'Person' => \Zabidok\OneRecordEntities\Entity\Agent\Person::class, 'PhysicalLogisticsObject' => PhysicalLogisticsObject::class, 'Piece' => \Zabidok\OneRecordEntities\Entity\Core\Piece::class, 'PieceDg' => \Zabidok\OneRecordEntities\Entity\DG\PieceDg::class, 'PieceLiveAnimals' => \Zabidok\OneRecordEntities\Entity\LiveAnimals\PieceLiveAnimals::class, 'Price' => \Zabidok\OneRecordEntities\Entity\Distribution\Price::class, 'Product' => \Zabidok\OneRecordEntities\Entity\Core\Product::class, 'ProductDg' => \Zabidok\OneRecordEntities\Entity\DG\ProductDg::class, 'PublicAuthority' => \Zabidok\OneRecordEntities\Entity\Agent\PublicAuthority::class, 'Question' => \Zabidok\OneRecordEntities\Entity\Common\Question::class, 'Ratings' => \Zabidok\OneRecordEntities\Entity\Distribution\Ratings::class, 'SecurityDeclaration' => \Zabidok\OneRecordEntities\Entity\Core\SecurityDeclaration::class, 'Sensor' => \Zabidok\OneRecordEntities\Entity\Common\Sensor::class, 'Shipment' => \Zabidok\OneRecordEntities\Entity\Core\Shipment::class, 'Storage' => \Zabidok\OneRecordEntities\Entity\Activity\Storage::class, 'Storing' => \Zabidok\OneRecordEntities\Entity\Action\Storing::class, 'TransportLegs' => \Zabidok\OneRecordEntities\Entity\Distribution\TransportLegs::class, 'TransportMeans' => \Zabidok\OneRecordEntities\Entity\Core\TransportMeans::class, 'TransportMovement' => \Zabidok\OneRecordEntities\Entity\Activity\TransportMovement::class, 'ULD' => \Zabidok\OneRecordEntities\Entity\Core\ULD::class, 'UnitComposition' => \Zabidok\OneRecordEntities\Entity\Activity\UnitComposition::class, 'Waybill' => \Zabidok\OneRecordEntities\Entity\Core\Waybill::class])]
abstract class LogisticsObject implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * References to the CheckActions performed on the object.
     *
     * @var Collection<int, Check>
     */
    #[ORM\ManyToMany(targetEntity: Check::class)]
    #[ORM\JoinTable(name: 'logistics_object_checks')]
    #[ORM\JoinColumn(name: 'logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'check_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $checks;

    /**
     * Events object.
     *
     * @var Collection<int, LogisticsEvent>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsEvent::class)]
    #[ORM\JoinTable(name: 'logistics_object_events')]
    #[ORM\JoinColumn(name: 'logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_event_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $events;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ExternalReference>
     */
    #[ORM\ManyToMany(targetEntity: ExternalReference::class)]
    #[ORM\JoinTable(name: 'logistics_object_external_references')]
    #[ORM\JoinColumn(name: 'logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'external_reference_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $externalReferences;

    /**
     * Indicator whether a logistics object is a skeleton object.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $skeletonIndicator = null;

    /**
     * Indicates the orchestration version used to map the information with messaging standards.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $usesOrchestration = null;

    /**
     * The URI of the Logistics Object this proxy row stands in for, when it is hosted on a different ONE Record server. Null for a locally hosted object.
     */
    #[ORM\Column(nullable: true, unique: true)]
    private ?string $externalUri = null;

    /**
     * Whether this row is a proxy for a Logistics Object hosted on a different ONE Record server, rather than an object this server actually owns.
     */
    #[ORM\Column(options: ['default' => false])]
    private bool $isRemote = false;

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
        $this->checks = new ArrayCollection();
        $this->events = new ArrayCollection();
        $this->externalReferences = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Check>
     */
    public function getChecks(): Collection
    {
        return $this->checks;
    }

    public function addCheck(Check $check): static
    {
        if (!$this->checks->contains($check)) {
            $this->checks->add($check);
        }

        return $this;
    }

    public function removeCheck(Check $check): static
    {
        if ($this->checks->removeElement($check) && $this->checks->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('checks');
        }

        return $this;
    }

    /**
     * @return Collection<int, LogisticsEvent>
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function addEvent(LogisticsEvent $event): static
    {
        if (!$this->events->contains($event)) {
            $this->events->add($event);
        }

        return $this;
    }

    public function removeEvent(LogisticsEvent $event): static
    {
        if ($this->events->removeElement($event) && $this->events->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('events');
        }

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

    public function isSkeletonIndicator(): ?bool
    {
        return $this->skeletonIndicator;
    }

    public function setSkeletonIndicator(?bool $skeletonIndicator): static
    {
        $this->skeletonIndicator = $skeletonIndicator;

        return $this;
    }

    public function getUsesOrchestration(): ?string
    {
        return $this->usesOrchestration;
    }

    public function setUsesOrchestration(?string $usesOrchestration): static
    {
        $this->usesOrchestration = $usesOrchestration;

        return $this;
    }

    public function getExternalUri(): ?string
    {
        return $this->externalUri;
    }

    public function setExternalUri(?string $externalUri): static
    {
        $this->externalUri = $externalUri;

        return $this;
    }

    public function isRemote(): bool
    {
        return $this->isRemote;
    }

    public function setIsRemote(bool $isRemote): static
    {
        $this->isRemote = $isRemote;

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
