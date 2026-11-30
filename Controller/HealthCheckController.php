<?php

declare(strict_types=1);

namespace SmartAssert\HealthCheckBundle\Controller;

use SmartAssert\HealthCheckBundle\Model\Output;
use SmartAssert\HealthCheckBundle\Services\Identifier;
use SmartAssert\ServiceStatusInspector\ServiceStatusInspectorInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

readonly class HealthCheckController
{
    public function __construct(
        private ServiceStatusInspectorInterface $serviceStatusInspector,
        private Identifier $identifier,
    ) {
    }

    public function get(): JsonResponse
    {
        return new JsonResponse(
            new Output($this->serviceStatusInspector, $this->identifier),
            $this->serviceStatusInspector->isAvailable() ? 200 : 503
        );
    }
}
