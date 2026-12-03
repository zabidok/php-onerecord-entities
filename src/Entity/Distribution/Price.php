<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\ChargeCode;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Price associated to the offer/booking
 */
#[ORM\Entity]
class Price extends LogisticsObject
{
    /**
     * Charge code, refer to CargoXML Code List 1.1.
     */
    #[ORM\ManyToOne(targetEntity: ChargeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ChargeCode $chargeCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: BookingOption::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingOption $forBookingOption = null;

    /**
     * Total price.
     */
    #[ORM\Column(nullable: true)]
    private ?float $grandTotal = null;

    /**
     * Rating used for pricing.
     *
     * @var Collection<int, Ratings>
     */
    #[ORM\ManyToMany(targetEntity: Ratings::class)]
    #[ORM\JoinTable(name: 'price_ratings')]
    #[ORM\JoinColumn(name: 'price_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'ratings_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $ratings;

    public function __construct()
    {
        parent::__construct();
        $this->ratings = new ArrayCollection();
    }

    public function getChargeCode(): ?ChargeCode
    {
        return $this->chargeCode;
    }

    public function setChargeCode(?ChargeCode $chargeCode): static
    {
        $this->chargeCode = $chargeCode;

        return $this;
    }

    public function getForBookingOption(): ?BookingOption
    {
        return $this->forBookingOption;
    }

    public function setForBookingOption(?BookingOption $forBookingOption): static
    {
        $this->forBookingOption = $forBookingOption;

        return $this;
    }

    public function getGrandTotal(): ?float
    {
        return $this->grandTotal;
    }

    public function setGrandTotal(?float $grandTotal): static
    {
        $this->grandTotal = $grandTotal;

        return $this;
    }

    /**
     * @return Collection<int, Ratings>
     */
    public function getRatings(): Collection
    {
        return $this->ratings;
    }

    public function addRating(Ratings $rating): static
    {
        if (!$this->ratings->contains($rating)) {
            $this->ratings->add($rating);
        }

        return $this;
    }

    public function removeRating(Ratings $rating): static
    {
        if ($this->ratings->removeElement($rating) && $this->ratings->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('ratings');
        }

        return $this;
    }
}
