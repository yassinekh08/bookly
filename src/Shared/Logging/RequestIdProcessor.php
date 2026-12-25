<?php

declare(strict_types=1);

namespace App\Shared\Logging;

use App\Shared\Http\RequestIdListener;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\HttpFoundation\RequestStack;

#[AutoconfigureTag('monolog.processor')]
final readonly class RequestIdProcessor implements ProcessorInterface
{
    public function __construct(
        private RequestStack $requestStack,
    ) {
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        $request = $this->requestStack->getMainRequest();
        if (null === $request) {
            return $record;
        }

        $requestId = $request->attributes->get(RequestIdListener::ATTRIBUTE_NAME);
        if (!is_string($requestId)) {
            return $record;
        }

        return $record->with(extra: [
            ...$record->extra,
            'request_id' => $requestId,
        ]);
    }
}
