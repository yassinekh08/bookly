<?php

declare(strict_types=1);

namespace App\Shared\Http;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final readonly class RequestIdListener
{
    public const string HEADER_NAME = 'X-Request-Id';
    public const string ATTRIBUTE_NAME = '_request_id';

    private const string VALID_PATTERN = '/^[A-Za-z0-9._-]{1,64}$/';

    #[AsEventListener(event: KernelEvents::REQUEST, priority: 256)]
    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $incoming = $request->headers->get(self::HEADER_NAME);

        $requestId = (is_string($incoming) && 1 === preg_match(self::VALID_PATTERN, $incoming))
            ? $incoming
            : bin2hex(random_bytes(8));

        $request->attributes->set(self::ATTRIBUTE_NAME, $requestId);
    }

    #[AsEventListener(event: KernelEvents::RESPONSE, priority: -256)]
    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $requestId = $event->getRequest()->attributes->get(self::ATTRIBUTE_NAME);

        if (is_string($requestId)) {
            $event->getResponse()->headers->set(self::HEADER_NAME, $requestId);
        }
    }
}
