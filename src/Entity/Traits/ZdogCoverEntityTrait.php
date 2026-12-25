<?php

namespace Wexample\SymfonyZdog\Entity\Traits;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Its picture drawn rather than shown: a Zdog scene, as js-zdog's schema has
 * it (schema/zdog-scene.schema.json), kept as JSON (`zdog_cover`) and drawn
 * by the vue component (vue/zdog-scene); none, whatever the application
 * draws instead.
 */
trait ZdogCoverEntityTrait
{
    /** @var array<string, mixed>|null */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $zdogCover = null;

    /** @return array<string, mixed>|null */
    public function getZdogCover(): ?array
    {
        return $this->zdogCover;
    }

    /** @param array<string, mixed>|null $zdogCover */
    public function setZdogCover(?array $zdogCover): static
    {
        $this->zdogCover = $zdogCover;

        return $this;
    }
}
