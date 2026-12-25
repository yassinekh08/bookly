<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Controller;

use App\Shared\Controller\HealthController;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
use Doctrine\DBAL\Result;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpFoundation\Response;

final class HealthControllerTest extends TestCase
{
    public function testShouldReturn200WhenDatabaseIsReachable(): void
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('executeQuery')
            ->willReturn($this->createStub(Result::class));

        $controller = new HealthController($connection, new NullLogger());
        $response = $controller();

        $payload = json_decode((string) $response->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertSame('ok', $payload['status']);
        self::assertSame('ok', $payload['database']);
        self::assertArrayHasKey('timestamp', $payload);
    }

    public function testShouldReturn503WhenDatabaseIsUnavailable(): void
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('executeQuery')
            ->willThrowException($this->createStub(DbalException::class));

        $controller = new HealthController($connection, new NullLogger());
        $response = $controller();

        $payload = json_decode((string) $response->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame(Response::HTTP_SERVICE_UNAVAILABLE, $response->getStatusCode());
        self::assertSame('degraded', $payload['status']);
        self::assertSame('unavailable', $payload['database']);
        self::assertArrayHasKey('timestamp', $payload);
    }
}
