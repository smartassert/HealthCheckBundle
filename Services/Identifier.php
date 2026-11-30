<?php

declare(strict_types=1);

namespace SmartAssert\HealthCheckBundle\Services;

readonly class Identifier implements \Stringable
{
    public function __construct(
        private ?string $identifier,
    ) {}

    public function __toString(): string
    {
        return (string) $this->identifier;
    }
}
