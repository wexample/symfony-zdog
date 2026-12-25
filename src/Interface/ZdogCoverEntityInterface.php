<?php

namespace Wexample\SymfonyZdog\Interface;

/**
 * An entity whose picture is drawn rather than shown: a Zdog scene, as
 * js-zdog's schema has it (schema/zdog-scene.schema.json) — ZdogCoverEntityTrait.
 */
interface ZdogCoverEntityInterface
{
    /** @return array<string, mixed>|null */
    public function getZdogCover(): ?array;

    /** @param array<string, mixed>|null $zdogCover */
    public function setZdogCover(?array $zdogCover): static;
}
