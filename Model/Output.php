<?php

declare(strict_types=1);

namespace SmartAssert\HealthCheckBundle\Model;

use SmartAssert\HealthCheckBundle\Services\Identifier;
use SmartAssert\ServiceStatusInspector\ServiceStatusInspector;

final readonly class Output implements \JsonSerializable
{
    public function __construct(
        private ServiceStatusInspector $serviceStatusInspector,
        private Identifier $identifier,
    ) {}

    /**
     * @return array{
     *     identifier: string|null,
     *     status: array<string, mixed>,
     * }
     */
    public function jsonSerialize(): array
    {
        $identifier = (string) $this->identifier;
        if ('' === $identifier) {
            $identifier = null;
        }

        return [
            'identifier' => $identifier,
            'status' => $this->serviceStatusInspector->get(),
        ];
    }
}
