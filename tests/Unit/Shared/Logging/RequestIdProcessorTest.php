<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Logging;

use App\Shared\Http\RequestIdListener;
use App\Shared\Logging\RequestIdProcessor;
use Monolog\Level;
use Monolog\LogRecord;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class RequestIdProcessorTest extends TestCase
{
    public function testShouldAttachRequestIdWhenPresentOnMainRequest(): void
    {
        $request = new Request();
        $request->attributes->set(RequestIdListener::ATTRIBUTE_NAME, 'req-abc-123');

        $stack = new RequestStack();
        $stack->push($request);

        $processor = new RequestIdProcessor($stack);
        $record = $this->createLogRecord();

        $processed = $processor($record);

        self::assertSame('req-abc-123', $processed->extra['request_id'] ?? null);
    }

    public function testShouldLeaveRecordUnchangedWhenNoRequestExists(): void
    {
        $processor = new RequestIdProcessor(new RequestStack());
        $record = $this->createLogRecord();

        $processed = $processor($record);

        self::assertArrayNotHasKey('request_id', $processed->extra);
    }

    private function createLogRecord(): LogRecord
    {
        return new LogRecord(
            datetime: new \DateTimeImmutable('2026-12-25T10:00:00Z'),
            channel: 'app',
            level: Level::Info,
            message: 'Test log message',
        );
    }
}
