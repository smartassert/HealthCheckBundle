<?php

declare(strict_types=1);

namespace SmartAssert\HealthCheckBundle\Tests\Unit\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SmartAssert\HealthCheckBundle\Controller\HealthCheckController;
use SmartAssert\HealthCheckBundle\Controller\StatusController;
use SmartAssert\HealthCheckBundle\Services\Identifier;
use SmartAssert\ServiceStatusInspector\ServiceStatusInspector;

class ControllerTest extends TestCase
{
    #[DataProvider('renderIdentifierDataProvider')]
    public function testHealthCheckRenderIdentifier(Identifier $identifier, ?string $expectedIdentifier): void
    {
        $serviceStatusInspector = new ServiceStatusInspector();
        $controller = new HealthCheckController($serviceStatusInspector, $identifier);

        $responseData = json_decode((string) $controller->get()->getContent(), true);
        \assert(is_array($responseData));

        self::assertSame($expectedIdentifier, $responseData['identifier']);
    }

    #[DataProvider('renderIdentifierDataProvider')]
    public function testStatusRenderIdentifier(Identifier $identifier, ?string $expectedIdentifier): void
    {
        $serviceStatusInspector = new ServiceStatusInspector();
        $controller = new StatusController($serviceStatusInspector, $identifier);

        $responseData = json_decode((string) $controller->get()->getContent(), true);
        \assert(is_array($responseData));

        self::assertSame($expectedIdentifier, $responseData['identifier']);
    }

    /**
     * @return array<mixed>
     */
    public static function renderIdentifierDataProvider(): array
    {
        return [
            'null' => [
                'identifier' => new Identifier(null),
                'expectedIdentifier' => null,
            ],
            'empty' => [
                'identifier' => new Identifier(''),
                'expectedIdentifier' => null,
            ],
            'non-empty' => [
                'identifier' => new Identifier('non-empty string value'),
                'expectedIdentifier' => 'non-empty string value',
            ],
        ];
    }
}
