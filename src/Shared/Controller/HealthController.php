<?php

declare(strict_types=1);

namespace App\Shared\Controller;

use Doctrine\DBAL\Connection;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class HealthController
{
    public function __construct(
        private Connection $connection,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/health', name: 'app_health', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $databaseStatus = 'ok';
        $httpStatus = Response::HTTP_OK;

        try {
            $this->connection->executeQuery('SELECT 1');
        } catch (\Throwable $exception) {
            $databaseStatus = 'unavailable';
            $httpStatus = Response::HTTP_SERVICE_UNAVAILABLE;

            $this->logger->error('Health check database ping failed.', [
                'exception_class' => $exception::class,
                'message' => $exception->getMessage(),
            ]);
        }

        return new JsonResponse([
            'status' => 'ok' === $databaseStatus ? 'ok' : 'degraded',
            'database' => $databaseStatus,
            'timestamp' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format(\DateTimeInterface::ATOM),
        ], $httpStatus);
    }
}
