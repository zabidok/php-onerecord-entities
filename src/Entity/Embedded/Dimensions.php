<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Dimension details
 */
#[ORM\Entity]
class Dimensions
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Height.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $height = null;

    /**
     * Length.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $length = null;

    /**
     * Volume.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $volume = null;

    /**
     * Width.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $width = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getHeight(): ?Value
    {
        return $this->height;
    }

    public function setHeight(?Value $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function getLength(): ?Value
    {
        return $this->length;
    }

    public function setLength(?Value $length): static
    {
        $this->length = $length;

        return $this;
    }

    public function getVolume(): ?Value
    {
        return $this->volume;
    }

    public function setVolume(?Value $volume): static
    {
        $this->volume = $volume;

        return $this;
    }

    public function getWidth(): ?Value
    {
        return $this->width;
    }

    public function setWidth(?Value $width): static
    {
        $this->width = $width;

        return $this;
    }
}
